<?php
/**
 * Secure HTTP Headers Configuration
 * This file sets all necessary security headers to protect against common web vulnerabilities
 * Include this file at the very beginning of every page (before any output)
 */

// Prevent MIME-sniffing attacks
header('X-Content-Type-Options: nosniff');

// Prevent clickjacking attacks
header('X-Frame-Options: DENY');

// Enable browser XSS protection
header('X-XSS-Protection: 1; mode=block');

// Content Security Policy - Prevents XSS and injection attacks
// This policy allows scripts only from the same origin
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self'; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");

// Strict Transport Security - Forces HTTPS connection
// max-age=31536000 means 1 year; includeSubDomains applies to all subdomains
header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');

// Referrer Policy - Controls how much referrer information is shared
header('Referrer-Policy: strict-origin-when-cross-origin');

// Permissions Policy - Restricts access to browser APIs
header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=(), usb=(), magnetometer=(), gyroscope=(), accelerometer=()');

// Remove server information headers to prevent information disclosure
header_remove('Server');
header_remove('X-Powered-By');
header_remove('X-AspNet-Version');
header_remove('X-Runtime');

// Set custom server header (generic, no version info)
header('Server: WebServer');

// Prevent caching of sensitive pages
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Set content type to UTF-8
header('Content-Type: text/html; charset=utf-8');
?>
