<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/controllers/AuthController.php';
require_once dirname(__DIR__) . '/controllers/DashboardController.php';
require_once dirname(__DIR__) . '/controllers/ReportController.php';
require_once dirname(__DIR__) . '/controllers/AnnouncementController.php';
require_once dirname(__DIR__) . '/controllers/NotificationController.php';
require_once dirname(__DIR__) . '/controllers/ResourceController.php';
require_once dirname(__DIR__) . '/controllers/AccountController.php';
require_once dirname(__DIR__) . '/controllers/LetterController.php';
require_once dirname(__DIR__) . '/controllers/OperationController.php';
require_once dirname(__DIR__) . '/controllers/ContentController.php';
require_once dirname(__DIR__) . '/controllers/BackupController.php';

function dispatchApi(PDO $connection, array $configuration): void
{
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $apiMarker = '/api/v1';
    $markerPosition = is_string($requestPath) ? strpos($requestPath, $apiMarker) : false;
    if ($markerPosition === false) {
        jsonError(404, 'not_found', 'Endpoint tidak ditemukan.');
    }

    $route = trim(substr($requestPath, $markerPosition + strlen($apiMarker)), '/');
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($route === 'health' && $method === 'GET') {
        $connection->query('SELECT 1')->fetchColumn();
        jsonSuccess(['status' => 'ok']);
    }
    if ($route === 'auth/login' && $method === 'POST') {
        login($connection, $configuration);
    }
    if ($route === 'auth/register' && $method === 'POST') {
        registerAccount($connection);
    }
    if ($route === 'auth/password-reset/request' && $method === 'POST') {
        requestPasswordReset($connection);
    }
    if ($route === 'auth/password-reset/complete' && $method === 'POST') {
        completePasswordReset($connection);
    }
    if ($route === 'auth/logout' && $method === 'POST') {
        logout($connection, $configuration);
    }
    if ($route === 'auth/me' && $method === 'GET') {
        currentUser($connection);
    }
    if ($route === 'auth/profile' && $method === 'PATCH') {
        updateAccountProfile($connection);
    }
    if ($route === 'auth/password' && $method === 'POST') {
        changeAccountPassword($connection);
    }
    if (preg_match('/\Asessions\/([1-9][0-9]*)\/revoke\z/', $route, $sessionMatch) === 1 && $method === 'POST') {
        revokeSession($connection, authenticatedUser($connection), (int) $sessionMatch[1]);
    }
    if ($route === 'backups/schedule' && $method === 'GET') {
        backupSchedule($connection);
    }
    if ($route === 'backups/schedule' && $method === 'PUT') {
        updateBackupSchedule($connection, authenticatedUser($connection));
    }
    if ($route === 'backups' && $method === 'POST') {
        runBackupNow($connection, authenticatedUser($connection));
    }
    if ($route === 'backups' && $method === 'GET') {
        listBackups($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Abackups\/([1-9][0-9]*)\/download\z/', $route, $backupMatch) === 1 && $method === 'GET') {
        downloadBackup($connection, authenticatedUser($connection), (int) $backupMatch[1]);
    }
    if (preg_match('/\Abackups\/([1-9][0-9]*)\/restore\z/', $route, $backupMatch) === 1 && $method === 'POST') {
        restoreBackup($connection, authenticatedUser($connection), (int) $backupMatch[1]);
    }
    if ($route === 'registrations/pending' && $method === 'GET') {
        pendingRegistrations($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Aregistrations\/([1-9][0-9]*)\/approve\z/', $route, $registrationMatch) === 1 && $method === 'POST') {
        approveRegistration($connection, authenticatedUser($connection), (int) $registrationMatch[1]);
    }
    if (preg_match('/\Aregistrations\/([1-9][0-9]*)\/reject\z/', $route, $registrationMatch) === 1 && $method === 'POST') {
        rejectRegistration($connection, authenticatedUser($connection), (int) $registrationMatch[1]);
    }
    if (preg_match('/\Ausers\/([1-9][0-9]*)\/assignment\z/', $route, $userMatch) === 1 && $method === 'PATCH') {
        updateUserAssignment($connection, authenticatedUser($connection), (int) $userMatch[1]);
    }
    if ($route === 'letters' && $method === 'POST') {
        createLetterRequest($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Aletters\/([1-9][0-9]*)\/decision\z/', $route, $letterMatch) === 1 && $method === 'POST') {
        decideLetterRequest($connection, authenticatedUser($connection), (int) $letterMatch[1]);
    }
    if (preg_match('/\Aletters\/([1-9][0-9]*)\/pdf\z/', $route, $letterMatch) === 1 && $method === 'GET') {
        letterPdf($connection, authenticatedUser($connection), (int) $letterMatch[1]);
    }
    if ($route === 'families' && $method === 'POST') {
        createFamily($connection, authenticatedUser($connection));
    }
    if ($route === 'regions/rw' && $method === 'POST') {
        createRw($connection, authenticatedUser($connection));
    }
    if ($route === 'regions/rt' && $method === 'POST') {
        createRt($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Afamilies\/([1-9][0-9]*)\z/', $route, $familyMatch) === 1 && $method === 'PATCH') {
        updateFamily($connection, authenticatedUser($connection), (int) $familyMatch[1]);
    }
    if (preg_match('/\Afamilies\/([1-9][0-9]*)\z/', $route, $familyMatch) === 1 && $method === 'DELETE') {
        deleteFamily($connection, authenticatedUser($connection), (int) $familyMatch[1]);
    }
    if ($route === 'residents' && $method === 'POST') {
        createResident($connection, authenticatedUser($connection));
    }
    if ($route === 'mutations' && $method === 'POST') {
        createResidentMutation($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Amutations\/([1-9][0-9]*)\/decision\z/', $route, $mutationMatch) === 1 && $method === 'POST') {
        decideResidentMutation($connection, authenticatedUser($connection), (int) $mutationMatch[1]);
    }
    if (preg_match('/\Aresidents\/([1-9][0-9]*)\z/', $route, $residentMatch) === 1 && $method === 'PATCH') {
        updateResident($connection, authenticatedUser($connection), (int) $residentMatch[1]);
    }
    if (preg_match('/\Aresidents\/([1-9][0-9]*)\z/', $route, $residentMatch) === 1 && $method === 'DELETE') {
        deleteResident($connection, authenticatedUser($connection), (int) $residentMatch[1]);
    }
    if ($route === 'invoices' && $method === 'POST') {
        createInvoice($connection, authenticatedUser($connection));
    }
    if ($route === 'invoices/generate' && $method === 'POST') {
        generateInvoices($connection, authenticatedUser($connection));
    }
    if ($route === 'billing-periods' && $method === 'POST') {
        createBillingPeriod($connection, authenticatedUser($connection));
    }
    if ($route === 'fee-categories' && $method === 'POST') {
        createFeeCategory($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Afee-categories\/([1-9][0-9]*)\z/', $route, $categoryMatch) === 1) {
        if ($method === 'PATCH') {
            updateFeeCategory($connection, authenticatedUser($connection), (int) $categoryMatch[1]);
        }
        if ($method === 'DELETE') {
            deactivateFeeCategory($connection, authenticatedUser($connection), (int) $categoryMatch[1]);
        }
    }
    if ($route === 'fee-rules' && $method === 'POST') {
        createFeeRule($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Afee-rules\/([1-9][0-9]*)\z/', $route, $ruleMatch) === 1) {
        if ($method === 'PATCH') {
            updateFeeRule($connection, authenticatedUser($connection), (int) $ruleMatch[1]);
        }
        if ($method === 'DELETE') {
            deactivateFeeRule($connection, authenticatedUser($connection), (int) $ruleMatch[1]);
        }
    }
    if ($route === 'payments' && $method === 'POST') {
        createPayment($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Apayments\/([1-9][0-9]*)\/receipt\z/', $route, $paymentMatch) === 1 && $method === 'GET') {
        paymentReceipt($connection, authenticatedUser($connection), (int) $paymentMatch[1]);
    }
    if ($route === 'cash-transactions' && $method === 'POST') {
        createCashTransaction($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Ainvoices\/([1-9][0-9]*)\z/', $route, $invoiceMatch) === 1 && $method === 'PATCH') {
        updateInvoice($connection, authenticatedUser($connection), (int) $invoiceMatch[1]);
    }
    if (preg_match('/\Ainvoices\/([1-9][0-9]*)\z/', $route, $invoiceMatch) === 1 && $method === 'DELETE') {
        deleteInvoice($connection, authenticatedUser($connection), (int) $invoiceMatch[1]);
    }
    if (preg_match('/\Apayments\/([1-9][0-9]*)\/decision\z/', $route, $paymentMatch) === 1 && $method === 'POST') {
        decidePayment($connection, authenticatedUser($connection), (int) $paymentMatch[1]);
    }
    if ($route === 'announcements' && $method === 'POST') {
        writeAnnouncement($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Aannouncements\/([1-9][0-9]*)\z/', $route, $announcementMatch) === 1 && $method === 'PATCH') {
        writeAnnouncement($connection, authenticatedUser($connection), (int) $announcementMatch[1]);
    }
    if (preg_match('/\Aannouncements\/([1-9][0-9]*)\z/', $route, $announcementMatch) === 1 && $method === 'DELETE') {
        deleteAnnouncement($connection, authenticatedUser($connection), (int) $announcementMatch[1]);
    }
    if ($route === 'activities' && $method === 'POST') {
        writeActivity($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Aactivities\/([1-9][0-9]*)\z/', $route, $activityMatch) === 1 && $method === 'PATCH') {
        writeActivity($connection, authenticatedUser($connection), (int) $activityMatch[1]);
    }
    if (preg_match('/\Aactivities\/([1-9][0-9]*)\z/', $route, $activityMatch) === 1 && $method === 'DELETE') {
        deleteActivity($connection, authenticatedUser($connection), (int) $activityMatch[1]);
    }
    if (preg_match('/\Aactivities\/([1-9][0-9]*)\/attendance\z/', $route, $activityMatch) === 1 && $method === 'POST') {
        updateActivityAttendance($connection, authenticatedUser($connection), (int) $activityMatch[1]);
    }
    if ($route === 'complaints' && $method === 'POST') {
        createComplaint($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Acomplaints\/([1-9][0-9]*)\/decision\z/', $route, $complaintMatch) === 1 && $method === 'POST') {
        decideComplaint($connection, authenticatedUser($connection), (int) $complaintMatch[1]);
    }
    if (preg_match('/\Asurveys\/([1-9][0-9]*)\/responses\z/', $route, $surveyMatch) === 1 && $method === 'POST') {
        submitSurveyResponse($connection, authenticatedUser($connection), (int) $surveyMatch[1]);
    }
    if ($route === 'surveys' && $method === 'POST') {
        createSurvey($connection, authenticatedUser($connection));
    }

    if ($route === 'dashboard/summary' && $method === 'GET') {
        dashboardSummary($connection, authenticatedUser($connection));
    }
    if ($route === 'reports/cash-flow' && $method === 'GET') {
        cashFlowReport($connection, authenticatedUser($connection));
    }
    if ($route === 'announcements' && $method === 'GET') {
        listAnnouncements($connection, authenticatedUser($connection));
    }
    if ($route === 'notifications' && $method === 'GET') {
        listNotifications($connection, authenticatedUser($connection));
    }
    if ($route === 'notifications/read-all' && $method === 'POST') {
        markAllNotificationsRead($connection, authenticatedUser($connection));
    }
    if (preg_match('/\Anotifications\/([1-9][0-9]*)\/read\z/', $route, $notificationMatch) === 1 && $method === 'POST') {
        markNotificationRead($connection, authenticatedUser($connection), (int) $notificationMatch[1]);
    }
    if (preg_match('/\Aresources\/([a-z-]+)\z/', $route, $resourceMatch) === 1 && $method === 'GET') {
        listResource($connection, authenticatedUser($connection), $resourceMatch[1]);
    }

    $knownRoutes = [
        'health' => ['GET'],
        'auth/login' => ['POST'],
        'auth/register' => ['POST'],
        'auth/logout' => ['POST'],
        'auth/me' => ['GET'],
        'auth/profile' => ['PATCH'],
        'auth/password' => ['POST'],
        'cash-transactions' => ['POST'],
        'backups/schedule' => ['GET', 'PUT'],
        'backups' => ['GET', 'POST'],
        'registrations/pending' => ['GET'],
        'payments' => ['POST'],
        'letters' => ['POST'],
        'surveys' => ['POST'],
        'dashboard/summary' => ['GET'],
        'reports/cash-flow' => ['GET'],
        'announcements' => ['GET'],
        'notifications' => ['GET'],
        'notifications/read-all' => ['POST'],
        'families' => ['POST'],
        'residents' => ['POST'],
        'mutations' => ['POST'],
        'regions/rw' => ['POST'],
        'regions/rt' => ['POST'],
        'invoices' => ['POST'],
        'invoices/generate' => ['POST'],
        'billing-periods' => ['POST'],
        'fee-categories' => ['POST'],
        'fee-rules' => ['POST'],
        'activities' => ['POST'],
        'complaints' => ['POST'],
    ];
    if (preg_match('/\Aresources\/[a-z-]+\z/', $route) === 1) {
        $knownRoutes[$route] = ['GET'];
    }
    if (preg_match('/\Aregistrations\/[1-9][0-9]*\/approve\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Aregistrations\/[1-9][0-9]*\/reject\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Ausers\/[1-9][0-9]*\/assignment\z/', $route) === 1) {
        $knownRoutes[$route] = ['PATCH'];
    }
    if (preg_match('/\Asessions\/[1-9][0-9]*\/revoke\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Abackups\/[1-9][0-9]*\/download\z/', $route) === 1) {
        $knownRoutes[$route] = ['GET'];
    }
    if (preg_match('/\Abackups\/[1-9][0-9]*\/restore\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Aletters\/[1-9][0-9]*\/decision\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Aletters\/[1-9][0-9]*\/pdf\z/', $route) === 1) {
        $knownRoutes[$route] = ['GET'];
    }
    if (preg_match('/\A(?:families|residents|invoices|announcements|activities)\/[1-9][0-9]*\z/', $route) === 1) {
        $knownRoutes[$route] = ['PATCH', 'DELETE'];
    }
    if (preg_match('/\Apayments\/[1-9][0-9]*\/decision\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Amutations\/[1-9][0-9]*\/decision\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Apayments\/[1-9][0-9]*\/receipt\z/', $route) === 1) {
        $knownRoutes[$route] = ['GET'];
    }
    if (preg_match('/\Acomplaints\/[1-9][0-9]*\/decision\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Aactivities\/[1-9][0-9]*\/attendance\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Asurveys\/[1-9][0-9]*\/responses\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (preg_match('/\Afee-categories\/[1-9][0-9]*\z/', $route) === 1
        || preg_match('/\Afee-rules\/[1-9][0-9]*\z/', $route) === 1) {
        $knownRoutes[$route] = ['DELETE'];
        $knownRoutes[$route][] = 'PATCH';
    }
    if (preg_match('/\Anotifications\/[1-9][0-9]*\/read\z/', $route) === 1) {
        $knownRoutes[$route] = ['POST'];
    }
    if (isset($knownRoutes[$route])) {
        header('Allow: ' . implode(', ', $knownRoutes[$route]));
        jsonError(405, 'method_not_allowed', 'Metode HTTP tidak diizinkan untuk endpoint ini.');
    }

    jsonError(404, 'not_found', 'Endpoint tidak ditemukan.');
}
