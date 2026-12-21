<?php
declare(strict_types=1);

/*
 * Full Name: NG JIA HUI
 * Student Reg. Number: 18DIT25F1015
 * Class: SW4_G2
 * Track & Group: G2
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/config.php';
$pageTitle = $pageTitle ?? (APP_NAME . ' - ' . STUDENT_ID);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 960px; margin: 28px auto; padding: 0 16px; line-height: 1.5; background: #f8f9fa; }
        header { background: #1f2937; color: #fff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        header a { color: #fff; text-decoration: none; }
        footer { border-top: 1px solid #ddd; padding-top: 12px; margin-top: 32px; color: #555; font-size: 14px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 6px; padding: 16px; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input, select, button { padding: 8px 10px; font-size: 15px; }
        .alert-error { background: #fdecec; border: 1px solid #e06c75; padding: 10px 12px; margin-bottom: 16px; }
        .alert-ok { background: #eef9f0; border: 1px solid #4caf50; padding: 10px 12px; margin-bottom: 16px; }
        .alert-info { background: #e0f2fe; border: 1px solid #7dd3fc; color: #0369a1; padding: 12px 14px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>
<header>
    <a href="index.php"><strong><?= e(APP_NAME) ?></strong></a>
    <span><?= e(STUDENT_ID) ?></span>
</header>
<main> 