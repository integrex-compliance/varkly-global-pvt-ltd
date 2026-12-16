<?php
// Non-QMS firms do not use intermediate field visit reporting.
if (!function_exists('fetchIntermediateReportsByDate')) {
    function fetchIntermediateReportsByDate(PDO $db, int $userId, string $systemCode, string $startDate, string $endDate): array {
        return [];
    }
}
