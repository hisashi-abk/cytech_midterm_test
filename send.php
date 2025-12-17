<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$name = $_POST['name'] ?? '';
$companyName = $_POST['companyName'] ?? '';
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? '';
$message = $_POST['message'] ?? '';

$to = 'admin@example.com';
$subject = 'お問い合わせがありました';

$body =
    "お名前: {$name}\n" .
    "会社名: {$companyName}\n" .
    "メールアドレス: {$email}\n" .
    "年齢: {$age}\n\n" .
    "お問い合わせ内容:\n{$message}\n";

$headers = "From: {$email}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$result = mail($to, $subject, $body, $headers);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>問い合わせフォーム - 送信完了画面</title>
</head>

<body>
    <header>
        <h1>問い合わせフォーム - 送信完了画面</h1>
    </header>

    <main>
        <?php if ($result): ?>
            <p><?php echo 'お問い合わせが送信されました。ありがとうございます！'; ?></p>
        <?php else: ?>
            <p style="color:red;">メール送信に失敗しました。</p>
        <?php endif; ?>

        <p><a href="contact.php">お問い合わせフォームに戻る</a></p>
    </main>
</body>

</html>
