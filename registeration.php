<?php
// registeration.php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['fname'])) {
    http_response_code(400);
    echo 0;
    exit;
}

$fname          = trim($_POST['fname'] ?? '');
$lname          = trim($_POST['lname'] ?? '');
$email          = trim($_POST['email'] ?? '');
$password       = $_POST['password'] ?? '';
$confirmpassword= $_POST['confirmpassword'] ?? '';
$industryName   = trim($_POST['industryName'] ?? '');
$typeOFindustry = trim($_POST['typeOFindustry'] ?? '');
$teamSize       = trim($_POST['teamSize'] ?? '');
$avgRevenueRaw  = trim($_POST['average_monthly_revenue'] ?? '');
$countryId      = trim($_POST['country_id'] ?? '');
$phoneNum       = trim($_POST['phoneNum'] ?? '');

if ($fname === '' || $lname === '' || $email === '' || $password === '') {
    echo 0;
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 0;
    exit;
}

if ($confirmpassword !== '' && $password !== $confirmpassword) {
    echo 0;
    exit;
}

$check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$check->execute(['email' => $email]);
if ($check->fetch()) {
    echo 'exists';
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$displayName  = $fname . ' ' . $lname;
$avgRevenue   = ($avgRevenueRaw !== '' && is_numeric($avgRevenueRaw)) ? (float)$avgRevenueRaw : null;

$baseSlug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($industryName ?: $fname));
$baseSlug = trim($baseSlug, '-') ?: 'company';
$portalSlug = $baseSlug . '-' . random_int(100, 999);

$stmt = $pdo->prepare("
    INSERT INTO users (
        role, first_name, last_name, display_name, email, password_hash,
        phone, mobile, country, business_name, industry, team_size,
        avg_monthly_revenue, portal_slug
    ) VALUES (
        'admin', :first_name, :last_name, :display_name, :email, :password_hash,
        :phone, :mobile, :country, :business_name, :industry, :team_size,
        :avg_monthly_revenue, :portal_slug
    )
");

$stmt->execute([
    'first_name'          => $fname,
    'last_name'           => $lname,
    'display_name'        => $displayName,
    'email'               => $email,
    'password_hash'       => $passwordHash,
    'phone'               => $phoneNum !== '' ? $phoneNum : null,
    'mobile'              => $phoneNum !== '' ? $phoneNum : null,
    'country'             => $countryId !== '' ? $countryId : null,
    'business_name'       => $industryName !== '' ? $industryName : null,
    'industry'            => $typeOFindustry !== '' ? $typeOFindustry : null,
    'team_size'           => $teamSize !== '' ? $teamSize : null,
    'avg_monthly_revenue' => $avgRevenue,
    'portal_slug'         => $portalSlug,
]);

echo 1;