function validateForm() {
    var name = document.getElementById("name").value;
    var companyName = document.getElementById("companyName").value;
    var email = document.getElementById("email").value;
    var age = document.getElementById("age").value;
    var message = document.getElementById("message").value;

    if (name === "" || companyName === "" || email === "" || age === "" || message === "") {
        alert("必須項目が未入力です。入力内容をご確認ください。");
        return false;
    }

    var confirmMessage =
        "下記の内容を本当に送信しますか？\n\n" +
        "お名前➡️" + name + "\n" +
        "会社名➡️" + companyName + "\n" +
        "メールアドレス➡️" + email + "\n" +
        "年齢➡️" + age + "\n" +
        "お問い合わせ内容➡️" + message;

    return confirm(confirmMessage);
}

document.addEventListener('DOMContentLoaded', function () {
    var btn = document.querySelector('.color-change-btn');
    var footer = document.querySelector('footer');

    var colors = ['blue', 'red', 'yellow', 'gray'];
    var index = 0;

    btn.addEventListener('click', function () {
        footer.style.backgroundColor = colors[index];
        index = (index + 1) % colors.length;
    });
});
