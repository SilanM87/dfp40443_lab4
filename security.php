<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escape text before printing it inside HTML. */
function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** One random token per session, reused by every form. */
function csrfToken(): string
{
    if (!isset($_SESSION['csrfToken'])) {
        $_SESSION['csrfToken'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrfToken'];
}

/** Compare in constant time so the token cannot be guessed by timing. */
function isValidToken(string $token): bool
{
    return hash_equals(csrfToken(), $token);
}

/** Create a new maths question and remember its answer in the session. */
function newCaptcha(): string
{
    $left = random_int(1, 9);
    $right = random_int(1, 9);
    $_SESSION['captchaAnswer'] = $left + $right;
    return $left . ' + ' . $right;
}

/** Each question is valid once; the answer is removed after checking. */
function isCorrectCaptcha(string $answer): bool
{
    $expected = $_SESSION['captchaAnswer'] ?? null;
    unset($_SESSION['captchaAnswer']);
    return $expected !== null && $answer === (string) $expected;
}
