

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLOWERSs</title>
    <link rel="stylesheet" href="../csss/stylee.css">
    <link rel="stylesheet" href="../css/all.min.css">
    <style>
#responseMessage {
    padding: 5px;
    box-shadow: rgba(0, 0, 0, 0.1);
    margin-top: 20px;
    border-radius: 10px;
    background-color: #FEB6B7; 
    color:#070607;
    font-weight: bolder;
    font-size: larger;
    border: 1px solid black;
    text-align: center;
    
}

/* لو صار خطأ */
#responseMessage.error {
    background-color: #FEB6B7;  
    color:#070607;
    font-weight: bolder;
    border: 1px solid #f5c6cb;
}
</style>
</head>
<body>
    <?php
    include "../template/heder.php";
?>

            <div class="cell">
                <section class="form">
                <div class="right">
                    <form action="../insert.php" id="contactForm" method="POST" >
                        <h1>دعونا نتعاون!</h1>
                        
                            <div class="input-box">
                                <input type="text"  name="name"  placeholder="الاسم الأول والأخير" required>
                            </div>
                            <div class="input-box">
                                <input type="email"  name="email"  placeholder="الإميل" required>
                            </div>
                            <div class="input-box">
                                <input type="text"  name="phone"  placeholder="رقم الهاتف " required>
                            </div>
                
                            <div class="input-box2">
                                <input type="text"  name="message"  placeholder="اكتب رسالتك او استفسارك هنا.. " required>
                            </div>
                            <div class="send">
                            <i class="fa-regular fa-paper-plane-top"></i>
                                        <button type="submit" name="submit"  class="btn">إرسال</button>
                            </div>
                    </form>
                        </div>

                        
                        <!------------------------------------------------->
              
                <!------------------------------------------------->
                        <div class="lift">
                
                            <div class="mmj">
                               <img src="../img/hh.webp" alt="">
                                </div>
                        </div>
                
                </section>
                </div>
                <div id="responseMessage" ></div>
    </section>
</div>
<script>
                    document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch('../insert.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        let messageDiv = document.getElementById('responseMessage');
        messageDiv.classList.remove('error'); // نشيل خطأ لو موجود
        messageDiv.innerHTML = "تم إرسال رسالتك بنجاح! شكراً لك.";
        document.getElementById('contactForm').reset();
    })
    .catch(error => {
        let messageDiv = document.getElementById('responseMessage');
        messageDiv.classList.add('error'); // نضيف كلاس الخطأ
        messageDiv.innerHTML = "حدث خطأ، حاول مرة أخرى.";
    });
});
                </script>