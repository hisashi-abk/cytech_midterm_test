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

if ($name === '' || $companyName === '' || $email === '' || $age === '' || $message === '') {
    echo '<p style="color:red;">入力されていない項目があります。</p>';
    echo '<a href="contact.php">戻る</a>';
    exit;
}

function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 確認画面</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h2>お問い合わせフォーム - 確認画面</h2>
    </header>

    <div class="container">
        <aside class="sidebar">
            <ul>
                <li><a href="#">トップページ</a></li>
                <li><a href="#">人気投稿</a></li>
                <li><a href="#">エンジニアおすすめ商品</a></li>
                <li><a href="#">エンジニアおすすめ記事</a></li>
                <li><a href="#">投稿ページ</a></li>
            </ul>
        </aside>

        <main>
            <table border="3">
                <tr>
                    <th>お名前</th>
                    <td><?= h($name) ?></td>
                </tr>
                <tr>
                    <th>会社名</th>
                    <td><?= h($companyName) ?></td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td><?= h($email) ?></td>
                </tr>
                <tr>
                    <th>年齢</th>
                    <td><?= h($age) ?></td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td><?= nl2br(h($message)) ?></td>
                </tr>
            </table>

            <form action="send.php" method="post">
                <input type="hidden" name="name" value="<?= h($name) ?>">
                <input type="hidden" name="companyName" value="<?= h($companyName) ?>">
                <input type="hidden" name="email" value="<?= h($email) ?>">
                <input type="hidden" name="age" value="<?= h($age) ?>">
                <input type="hidden" name="message" value="<?= h($message) ?>">

                <input type="button" value="戻る" onclick="history.back()">
                <input type="submit" value="送信">
            </form>
        </main>
    </div>
</body>

</html>
