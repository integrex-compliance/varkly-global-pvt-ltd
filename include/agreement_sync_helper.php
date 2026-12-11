<?php
/**
 * AITF Customer Agreement Auto-Sync Helper
 *
 * Automatically keeps all customer reference numbers and audit records synchronized
 * with the authoritative agreement number (from certification_aggrement / customer_info)
 * without requiring manual DB queries.
 */

if (!function_exists('aitf_strip_rc_rev_suffix')) {
    /**
     * Strip any trailing recertification/revision suffix (" Rc-1", "-RC-2", "/Rev 1", etc.)
     * to obtain the clean base agreement number.
     */
    function aitf_strip_rc_rev_suffix($agNo) {
        $agNo = trim((string)$agNo);
        while ($agNo !== '') {
            $stripped = preg_replace('/(?:\s*\/\s*Rev\s*\d+|[\s_-]+Rc-\d+)\s*$/i', '', $agNo);
            if ($stripped === null || $stripped === $agNo) {
                break;
            }
            $agNo = trim($stripped);
        }
        return $agNo;
    }
}

if (!function_exists('aitf_resolve_service_record')) {
    /**
     * Resolve a typed service ID (cr_id, ca_id, rc_id, sai_id, saii_id, sp_id, etc.)
     * or universal service_id into its universal service row.
     */
    function aitf_resolve_service_record($db, $serviceId, $customerId = null) {
        if (!$db || empty($serviceId)) {
            return null;
        }
        $sid = (int)$serviceId;
        if ($sid <= 0) {
            return null;
        }

        $typedTables = [
            ['table' => 'service_type_cr',   'col' => 'cr_id',   'svc' => 'service'],
            ['table' => 'service_type_rc',   'col' => 'rc_id',   'svc' => 'service'],
            ['table' => 'service_type_ca',   'col' => 'ca_id',   'svc' => 'service'],
            ['table' => 'service_type_sai',  'col' => 'sai_id',  'svc' => 'service'],
            ['table' => 'service_type_saii', 'col' => 'saii_id', 'svc' => 'service'],
            ['table' => 'service_type_sp',   'col' => 'sp_id',   'svc' => 'service'],
            ['table' => 'service_type_ta',   'col' => 'ta_id',   'svc' => 'service_id'],
            ['table' => 'service_type_ptr',  'col' => 'prt_id',  'svc' => 'service'],
        ];

        foreach ($typedTables as $meta) {
            try {
                $sql = "SELECT s.service_id, s.customer_id, s.service_type, s.is_deleted, t.{$meta['col']} AS typed_id
                        FROM {$meta['table']} t
                        INNER JOIN service s ON t.{$meta['svc']} = s.service_id
                        WHERE t.{$meta['col']} = :sid";
                $params = [':sid' => $sid];
                if (!empty($customerId)) {
                    $sql .= " AND s.customer_id = :cid";
                    $params[':cid'] = (int)$customerId;
                }
                $sql .= " LIMIT 1";
                $stmt = $db->prepare($sql);
                $stmt->execute($params);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($row) {
                    return $row;
                }
            } catch (Throwable $e) {
                continue;
            }
        }

        try {
            $sql = "SELECT service_id, customer_id, service_type, is_deleted, service_id AS typed_id
                    FROM service
                    WHERE service_id = :sid";
            $params = [':sid' => $sid];
            if (!empty($customerId)) {
                $sql .= " AND customer_id = :cid";
                $params[':cid'] = (int)$customerId;
            }
            $sql .= " LIMIT 1";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return $row;
            }
        } catch (Throwable $e) {}

        return null;
    }
}

if (!function_exists('aitf_get_customer_base_agreement')) {
    /**
     * Get the customer's original base agreement number (stripped of any Rc- / Rev suffixes).
     */
    function aitf_get_customer_base_agreement($db, $customerId) {
        if (!$db || empty($customerId)) {
            return '';
        }
        $cid = (int)$customerId;
        if ($cid <= 0) {
            return '';
        }

        try {
            $stmt = $db->prepare("SELECT aggrement_no FROM certification_aggrement
                                  WHERE customer_id = :cid
                                    AND aggrement_no IS NOT NULL
                                    AND aggrement_no != ''
                                  ORDER BY id ASC LIMIT 1");
            $stmt->execute([':cid' => $cid]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['aggrement_no'])) {
                $base = aitf_strip_rc_rev_suffix($row['aggrement_no']);
                if ($base !== '') {
                    return $base;
                }
            }
        } catch (Throwable $e) {}

        try {
            $stmt = $db->prepare("SELECT unique_id FROM customer_info WHERE id = :cid LIMIT 1");
            $stmt->execute([':cid' => $cid]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['unique_id'])) {
                $base = aitf_strip_rc_rev_suffix($row['unique_id']);
                if ($base !== '') {
                    return $base;
                }
            }
        } catch (Throwable $e) {}

        return '';
    }
}

if (!function_exists('aitf_get_contract_review_count')) {
    /**
     * Count non-deleted Contract Review (CR) services for a customer.
     * When $upToUniversalServiceId is provided, counts CR services up to and including that service_id.
     */
    function aitf_get_contract_review_count($db, $customerId, $upToUniversalServiceId = null) {
        if (!$db || empty($customerId)) {
            return 0;
        }
        $cid = (int)$customerId;
        if ($cid <= 0) {
            return 0;
        }

        $sql = "SELECT COUNT(*)
                FROM service
                WHERE customer_id = :cid
                  AND service_type = 'CR'
                  AND (is_deleted IS NULL OR is_deleted = '' OR UPPER(is_deleted) != 'YES')";
        $params = [':cid' => $cid];

        if (!empty($upToUniversalServiceId) && (int)$upToUniversalServiceId > 0) {
            $sql .= " AND service_id <= :upto_sid";
            $params[':upto_sid'] = (int)$upToUniversalServiceId;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }
}

if (!function_exists('aitf_get_rc_info_for_service')) {
    /**
     * Compute the exact Contract Review ordinal and Rc-{count} for a customer/service.
     *
     * Rules:
     * - 1st CR (cr_count = 1) => rc_count = 0 (base allotment only)
     * - 2nd CR (cr_count = 2) => rc_count = 1 ("<base> Rc-1")
     * - 3rd CR (cr_count = 3) => rc_count = 2 ("<base> Rc-2")
     * - Nth CR (cr_count = N) => rc_count = N - 1 ("<base> Rc-(N-1)")
     */
    function aitf_get_rc_info_for_service($db, $customerId, $serviceId = null) {
        $cid = (int)$customerId;
        $svcRecord = !empty($serviceId) ? aitf_resolve_service_record($db, $serviceId, $cid > 0 ? $cid : null) : null;
        if ($cid <= 0 && $svcRecord && !empty($svcRecord['customer_id'])) {
            $cid = (int)$svcRecord['customer_id'];
        }

        $universalSid = $svcRecord ? (int)$svcRecord['service_id'] : 0;
        $resolvedType = $svcRecord ? strtoupper(trim((string)$svcRecord['service_type'])) : '';
        $baseAllotment = aitf_get_customer_base_agreement($db, $cid);
        $crCount = aitf_get_contract_review_count($db, $cid, $universalSid > 0 ? $universalSid : null);

        $rcCount = max(0, $crCount - 1);

        // Edge-case fallback: if an RC service exists without full CR history in service table
        if ($resolvedType === 'RC' && $rcCount < 1 && $cid > 0) {
            $sqlRc = "SELECT COUNT(*) FROM service
                      WHERE customer_id = :cid
                        AND service_type = 'RC'
                        AND (is_deleted IS NULL OR is_deleted = '' OR UPPER(is_deleted) != 'YES')";
            $paramsRc = [':cid' => $cid];
            if ($universalSid > 0) {
                $sqlRc .= " AND service_id <= :upto_sid";
                $paramsRc[':upto_sid'] = $universalSid;
            }
            $stRc = $db->prepare($sqlRc);
            $stRc->execute($paramsRc);
            $rcSvcCount = (int)$stRc->fetchColumn();
            $rcCount = max(1, $rcSvcCount);
        } elseif ($resolvedType === 'CR' && $rcCount < 1 && $cid > 0 && $universalSid > 0) {
            // If 1st CR row is after a pre-existing CA/SA-I/SA-II (legacy imported client)
            $stPrev = $db->prepare("SELECT COUNT(*) FROM service
                                    WHERE customer_id = :cid
                                      AND service_type IN ('CA', 'SA-I', 'SA-II')
                                      AND (is_deleted IS NULL OR is_deleted = '' OR UPPER(is_deleted) != 'YES')
                                      AND service_id < :sid");
            $stPrev->execute([':cid' => $cid, ':sid' => $universalSid]);
            if ((int)$stPrev->fetchColumn() > 0) {
                $rcCount = max(1, $crCount);
            }
        }

        $agreementNo = $baseAllotment;
        if ($baseAllotment !== '' && $rcCount >= 1) {
            $agreementNo = $baseAllotment . ' Rc-' . $rcCount;
        }

        return [
            'customer_id'          => $cid,
            'base_allotment'       => $baseAllotment,
            'cr_count'             => $crCount,
            'rc_count'             => $rcCount,
            'is_rc_cycle'          => ($rcCount >= 1),
            'agreement_no'         => $agreementNo,
            'service_type'         => $resolvedType,
            'universal_service_id' => $universalSid,
            'service_found'        => ($svcRecord !== null && (!isset($svcRecord['is_deleted']) || strtoupper((string)$svcRecord['is_deleted']) !== 'YES')),
        ];
    }
}

if (!function_exists('aitf_repair_rc_agreements')) {
    /**
     * Automatically repair any certification_aggrement rows that have an Rc-X suffix
     * whose number does not match the customer's actual Contract Review count for that service.
     * Legacy "/Rev X" rows are preserved untouched.
     */
    function aitf_repair_rc_agreements($db, $customerId = null) {
        if (!$db) {
            return;
        }

        try {
            if (!empty($customerId)) {
                $stmt = $db->prepare("SELECT id, service, customer_id, aggrement_no
                                      FROM certification_aggrement
                                      WHERE customer_id = :cid
                                        AND aggrement_no IS NOT NULL
                                        AND aggrement_no LIKE '%Rc-%'
                                      ORDER BY id ASC");
                $stmt->execute([':cid' => (int)$customerId]);
            } else {
                $stmt = $db->query("SELECT id, service, customer_id, aggrement_no
                                    FROM certification_aggrement
                                    WHERE aggrement_no IS NOT NULL
                                      AND aggrement_no LIKE '%Rc-%'
                                    ORDER BY customer_id ASC, id ASC");
            }

            $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
            if (empty($rows)) {
                return;
            }

            $updStmt = $db->prepare("UPDATE certification_aggrement SET aggrement_no = :ag WHERE id = :id");

            foreach ($rows as $row) {
                $agNo = trim((string)$row['aggrement_no']);
                if (!preg_match('/[\s_-]+Rc-\d+\s*$/i', $agNo)) {
                    continue;
                }
                $cid = (int)$row['customer_id'];
                if ($cid <= 0 || empty($row['service'])) {
                    continue;
                }

                $rcInfo = aitf_get_rc_info_for_service($db, $cid, $row['service']);
                // Only repair when we have valid active service & CR history so orphan/legacy rows aren't touched
                if (!$rcInfo['service_found'] || $rcInfo['cr_count'] < 1 || $rcInfo['base_allotment'] === '') {
                    continue;
                }

                $expected = $rcInfo['agreement_no'];
                if ($expected !== '' && $expected !== $agNo) {
                    $updStmt->execute([':ag' => $expected, ':id' => (int)$row['id']]);
                }
            }
        } catch (Throwable $e) {
            error_log("aitf_repair_rc_agreements error: " . $e->getMessage());
        }
    }
}

if (!function_exists('aitf_sync_customer_agreement_numbers')) {
    function aitf_sync_customer_agreement_numbers($db, $customerId = null) {
        if (!$db) {
            return null;
        }

        try {
            if (!empty($customerId)) {
                $cid = (int)$customerId;
                if ($cid <= 0) {
                    return null;
                }

                // 0. Repair any wrong Rc-X counts for this customer first
                aitf_repair_rc_agreements($db, $cid);

                // 1. Fetch latest agreement number (INCLUDING Rc-X / Rev X) for customer_info.unique_id
                $latestStmt = $db->prepare("SELECT aggrement_no FROM certification_aggrement
                                            WHERE customer_id = :cid
                                              AND aggrement_no IS NOT NULL
                                              AND aggrement_no != ''
                                            ORDER BY id DESC LIMIT 1");
                $latestStmt->execute([':cid' => $cid]);
                $latestRow = $latestStmt->fetch(PDO::FETCH_ASSOC);

                $latestAgNo = ($latestRow && !empty($latestRow['aggrement_no'])) ? trim($latestRow['aggrement_no']) : null;

                // Fallback to customer_info.unique_id if no certification_aggrement entry exists yet
                if (empty($latestAgNo)) {
                    $cStmt = $db->prepare("SELECT unique_id FROM customer_info WHERE id = :cid");
                    $cStmt->execute([':cid' => $cid]);
                    $cRow = $cStmt->fetch(PDO::FETCH_ASSOC);
                    if ($cRow && !empty($cRow['unique_id'])) {
                        $latestAgNo = trim($cRow['unique_id']);
                    }
                }

                if (empty($latestAgNo)) {
                    return null;
                }

                // Ensure customer_info.unique_id matches the latest authoritative agreement number (including Rc-X)
                $db->prepare("UPDATE customer_info SET unique_id = :ag WHERE id = :cid AND (unique_id != :ag OR unique_id IS NULL)")
                   ->execute([':ag' => $latestAgNo, ':cid' => $cid]);

                // Sync allotment_count sequence number using the clean base agreement number (never Rc-X)
                $baseAgNo = aitf_get_customer_base_agreement($db, $cid);
                if ($baseAgNo !== '' && preg_match('/\/(\d+)$/', $baseAgNo, $m)) {
                    $seq = (int)$m[1];
                    $db->prepare("UPDATE allotment_count SET client_count = :cnt WHERE client_id = :cid AND client_count != :cnt")
                       ->execute([':cnt' => $seq, ':cid' => $cid]);
                }

                // Fetch latest non-RC agreement for legacy audit forms sync (preserving CA/SA-I/SA-II references)
                $agStmt = $db->prepare("SELECT aggrement_no FROM certification_aggrement
                                       WHERE customer_id = :cid
                                         AND aggrement_no IS NOT NULL
                                         AND aggrement_no != ''
                                         AND aggrement_no NOT LIKE '% Rc-%'
                                         AND aggrement_no NOT LIKE '%-RC-%'
                                       ORDER BY id DESC LIMIT 1");
                $agStmt->execute([':cid' => $cid]);
                $agRow = $agStmt->fetch(PDO::FETCH_ASSOC);
                $authNonRcAgNo = ($agRow && !empty($agRow['aggrement_no'])) ? trim($agRow['aggrement_no']) : null;

                if (!empty($authNonRcAgNo)) {
                    $db->prepare("UPDATE stage_oneaudit_id SET audit_ref_no = :ag WHERE ca_customer_id = :cid AND (audit_ref_no IS NULL OR audit_ref_no = '' OR (audit_ref_no != :ag AND audit_ref_no NOT LIKE '% Rc-%' AND audit_ref_no NOT LIKE '%-RC-%'))")
                       ->execute([':ag' => $authNonRcAgNo, ':cid' => $cid]);

                    $db->prepare("UPDATE audit_schedule_id SET ref_no = :ag WHERE customer_ca_id = :cid AND (ref_no IS NULL OR ref_no = '' OR (ref_no != :ag AND ref_no NOT LIKE '% Rc-%' AND ref_no NOT LIKE '%-RC-%'))")
                       ->execute([':ag' => $authNonRcAgNo, ':cid' => $cid]);

                    $db->prepare("UPDATE stage_twoaudit_id SET audit_ref_no = :ag WHERE customer_id = :cid AND (audit_ref_no IS NULL OR audit_ref_no = '' OR (audit_ref_no != :ag AND audit_ref_no NOT LIKE '% Rc-%' AND audit_ref_no NOT LIKE '%-RC-%'))")
                       ->execute([':ag' => $authNonRcAgNo, ':cid' => $cid]);

                    $db->prepare("UPDATE stage_i_audit_id SET referenceNumber = :ag WHERE customer_id = :cid AND (referenceNumber IS NULL OR referenceNumber = '' OR (referenceNumber != :ag AND referenceNumber NOT LIKE '% Rc-%' AND referenceNumber NOT LIKE '%-RC-%'))")
                       ->execute([':ag' => $authNonRcAgNo, ':cid' => $cid]);

                    $db->prepare("UPDATE stage_ii_audit_id SET reference_number = :ag WHERE customer_id = :cid AND (reference_number IS NULL OR reference_number = '' OR (reference_number != :ag AND reference_number NOT LIKE '% Rc-%' AND reference_number NOT LIKE '%-RC-%'))")
                       ->execute([':ag' => $authNonRcAgNo, ':cid' => $cid]);

                    $db->prepare("UPDATE control_formati_id SET control_ref_no = :ag WHERE customer_id = :cid AND (control_ref_no IS NULL OR control_ref_no = '' OR (control_ref_no != :ag AND control_ref_no NOT LIKE '% Rc-%' AND control_ref_no NOT LIKE '%-RC-%'))")
                       ->execute([':ag' => $authNonRcAgNo, ':cid' => $cid]);

                    $db->prepare("UPDATE control_formatii_id SET control2_ref_no = :ag WHERE customer_id = :cid AND (control2_ref_no IS NULL OR control2_ref_no = '' OR (control2_ref_no != :ag AND control2_ref_no NOT LIKE '% Rc-%' AND control2_ref_no NOT LIKE '%-RC-%'))")
                       ->execute([':ag' => $authNonRcAgNo, ':cid' => $cid]);
                }

                return $latestAgNo;
            } else {
                // Global batch sync across all customers
                // 0. Repair any wrong Rc-X counts in certification_aggrement
                aitf_repair_rc_agreements($db);

                // 1. Sync customer_info.unique_id to the latest agreement (INCLUDING Rc-X / Rev X)
                $db->exec("UPDATE customer_info ci
                           INNER JOIN (
                               SELECT ca1.customer_id, ca1.aggrement_no
                               FROM certification_aggrement ca1
                               INNER JOIN (
                                   SELECT customer_id, MAX(id) as max_id
                                   FROM certification_aggrement
                                   WHERE aggrement_no IS NOT NULL
                                     AND aggrement_no != ''
                                   GROUP BY customer_id
                               ) latest ON ca1.id = latest.max_id
                           ) auth ON ci.id = auth.customer_id
                           SET ci.unique_id = auth.aggrement_no
                           WHERE ci.unique_id != auth.aggrement_no OR ci.unique_id IS NULL");

                $db->exec("UPDATE allotment_count ac
                           INNER JOIN customer_info ci ON ac.client_id = ci.id
                           SET ac.client_count = CAST(SUBSTRING_INDEX(ci.unique_id, '/', -1) AS UNSIGNED)
                           WHERE ci.unique_id LIKE 'AITF/%'
                             AND ci.unique_id NOT LIKE '% Rc-%'
                             AND ci.unique_id NOT LIKE '%-RC-%'
                             AND ci.unique_id NOT LIKE '%/Rev %'
                             AND ac.client_count != CAST(SUBSTRING_INDEX(ci.unique_id, '/', -1) AS UNSIGNED)");

                $db->exec("UPDATE stage_oneaudit_id soa INNER JOIN customer_info ci ON soa.ca_customer_id = ci.id SET soa.audit_ref_no = ci.unique_id WHERE ci.unique_id IS NOT NULL AND ci.unique_id != '' AND ci.unique_id NOT LIKE '% Rc-%' AND ci.unique_id NOT LIKE '%-RC-%' AND soa.audit_ref_no != ci.unique_id");
                $db->exec("UPDATE audit_schedule_id asi INNER JOIN customer_info ci ON asi.customer_ca_id = ci.id SET asi.ref_no = ci.unique_id WHERE ci.unique_id IS NOT NULL AND ci.unique_id != '' AND ci.unique_id NOT LIKE '% Rc-%' AND ci.unique_id NOT LIKE '%-RC-%' AND asi.ref_no != ci.unique_id");
                $db->exec("UPDATE stage_twoaudit_id sta INNER JOIN customer_info ci ON sta.customer_id = ci.id SET sta.audit_ref_no = ci.unique_id WHERE ci.unique_id IS NOT NULL AND ci.unique_id != '' AND ci.unique_id NOT LIKE '% Rc-%' AND ci.unique_id NOT LIKE '%-RC-%' AND sta.audit_ref_no != ci.unique_id");
                $db->exec("UPDATE stage_i_audit_id sia INNER JOIN customer_info ci ON sia.customer_id = ci.id SET sia.referenceNumber = ci.unique_id WHERE ci.unique_id IS NOT NULL AND ci.unique_id != '' AND ci.unique_id NOT LIKE '% Rc-%' AND ci.unique_id NOT LIKE '%-RC-%' AND sia.referenceNumber != ci.unique_id");
                $db->exec("UPDATE stage_ii_audit_id siia INNER JOIN customer_info ci ON siia.customer_id = ci.id SET siia.reference_number = ci.unique_id WHERE ci.unique_id IS NOT NULL AND ci.unique_id != '' AND ci.unique_id NOT LIKE '% Rc-%' AND ci.unique_id NOT LIKE '%-RC-%' AND siia.reference_number != ci.unique_id");
                $db->exec("UPDATE control_formati_id cfi INNER JOIN customer_info ci ON cfi.customer_id = ci.id SET cfi.control_ref_no = ci.unique_id WHERE ci.unique_id IS NOT NULL AND ci.unique_id != '' AND ci.unique_id NOT LIKE '% Rc-%' AND ci.unique_id NOT LIKE '%-RC-%' AND cfi.control_ref_no != ci.unique_id");
                $db->exec("UPDATE control_formatii_id cfii INNER JOIN customer_info ci ON cfii.customer_id = ci.id SET cfii.control2_ref_no = ci.unique_id WHERE ci.unique_id IS NOT NULL AND ci.unique_id != '' AND ci.unique_id NOT LIKE '% Rc-%' AND ci.unique_id NOT LIKE '%-RC-%' AND cfii.control2_ref_no != ci.unique_id");

                return true;
            }
        } catch (Throwable $e) {
            error_log("aitf_sync_customer_agreement_numbers error: " . $e->getMessage());
            return null;
        }
    }
}
