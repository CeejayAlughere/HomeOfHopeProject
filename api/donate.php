<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../cause_repository.php';

requirePostRequest();

$pdo = getPDO();
$user = requireAuthenticatedUser($pdo);
$body = readJsonBody();

$causeId = filter_var($body['causeId'] ?? null, FILTER_VALIDATE_INT);
$bankName = cleanText($body['bankName'] ?? '');
$amount = filter_var($body['amount'] ?? null, FILTER_VALIDATE_FLOAT);
$allowedBanks = [
    'Absa',
    'Capitec',
    'FNB',
    'Nedbank',
    'Standard Bank',
    'Investec',
    'Other'
];

if ($causeId === false || $causeId <= 0) {
    sendJson(422, [
        'success' => false,
        'message' => 'Please select a valid cause.'
    ]);
}

if (!in_array($bankName, $allowedBanks, true)) {
    sendJson(422, [
        'success' => false,
        'message' => 'Please select a valid bank.'
    ]);
}

if ($amount === false || $amount <= 0 || $amount > 1000000) {
    sendJson(422, [
        'success' => false,
        'message' => 'Donation amount must be between R1 and R1,000,000.'
    ]);
}

// Older app versions omit this field. New Android requests supply a UUID.
$requestId = $body['clientRequestId'] ?? null;

if ($requestId !== null && (
    !is_string($requestId) ||
    !preg_match('/\A[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i', $requestId)
)) {
    sendJson(422, [
        'success' => false,
        'message' => 'Invalid donation request ID.'
    ]);
}

$userId = (int) $user['id'];
$causeId = (int) $causeId;
$amountInRand = number_format((float) $amount, 2, '.', '');

if ($requestId !== null && (float) $amountInRand !== (float) $amount) {
    sendJson(422, [
        'success' => false,
        'message' => 'Use no more than two decimal places for the donation amount.'
    ]);
}

function findDonationByRequest(PDO $pdo, int $userId, string $requestId): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id, cause_id, bank, amount
         FROM donations
         WHERE user_id = ? AND client_request_id = ?'
    );
    $stmt->execute([$userId, $requestId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row === false ? null : $row;
}

function respondToDonationReplay(
    array $row,
    int $causeId,
    string $bankName,
    string $amountInRand
): void {
    if ((int) $row['cause_id'] !== $causeId ||
        $row['bank'] !== $bankName ||
        number_format((float) $row['amount'], 2, '.', '') !== $amountInRand
    ) {
        sendJson(409, [
            'success' => false,
            'message' => 'This request ID was already used for different donation details.'
        ]);
        return;
    }

    sendJson(200, [
        'success' => true,
        'message' => 'Donation recorded. No payment was processed.',
        'donationId' => (int) $row['id']
    ]);
}

try {
    if ($requestId !== null) {
        $existing = findDonationByRequest($pdo, $userId, $requestId);
        if ($existing !== null) {
            respondToDonationReplay($existing, $causeId, $bankName, $amountInRand);
            return;
        }
    }

    if (findActiveCauseById($pdo, $causeId) === null) {
        sendJson(404, [
            'success' => false,
            'message' => 'The selected cause is unavailable.'
        ]);
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO donations
            (user_id, cause_id, name, email, amount, bank, donated_at, client_request_id)
         VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)'
    );

    try {
        $stmt->execute([
            $userId,
            $causeId,
            (string) $user['full_name'],
            (string) $user['email'],
            $amountInRand,
            $bankName,
            $requestId
        ]);
    } catch (PDOException $e) {
        // Two requests can both pass the first lookup. The unique index decides
        // which insert succeeds. Return that row to the other caller.
        if ($requestId === null || (int) ($e->errorInfo[1] ?? 0) !== 1062) {
            throw $e;
        }

        $existing = findDonationByRequest($pdo, $userId, $requestId);
        if ($existing === null) {
            throw $e;
        }

        respondToDonationReplay($existing, $causeId, $bankName, $amountInRand);
        return;
    }

    sendJson(201, [
        'success' => true,
        'message' => 'Donation recorded. No payment was processed.',
        'donationId' => (int) $pdo->lastInsertId()
    ]);
} catch (Throwable $e) {
    error_log('Create donation API error: ' . $e->getMessage());
    sendJson(500, [
        'success' => false,
        'message' => 'Unable to submit your donation right now.'
    ]);
}catch (Throwable $e) {
    error_log('Create donation API error: ' . $e->getMessage());
    sendJson(500, [
        'success' => false,
        'message' => 'Unable to submit your donation right now.'
    ]);
}
