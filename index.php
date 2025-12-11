<?php
require 'chinhsua.php';
?>
<!DOCTYPE html>
<html lang="vi">
   <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?php echo $title; ?></title>
      <meta property="og:title" content="Thông tin thanh toán TanDat">
      <meta property="og:description" content="Thông tin thanh toán - profile của TanDat">
      <meta property="og:type" content="website">
      <meta property="og:url" content="https://tandat.com/">
      <meta property="og:image" content="https://img.ziller.vn/ib/vi0cyCyE4N.jpg">
      <link rel="icon" href="https://i.upanh.org/2024/01/06/icon263f996fa0e6b64b4.png">
      <link rel="preconnect" href="https://fonts.googleapis.com/">
      <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&amp;display=swap"
         rel="stylesheet">
      <link rel="stylesheet" href="profile/assets/css/reset.css">
      <link rel="stylesheet" href="profile/assets/css/style.css">
      <link rel="stylesheet" href="profile/assets/css/light.css">
      <script src="profile/vendors/jquery/jquery-3.7.0.min.js"></script>
      <script disable-devtool-auto src='https://cdn.jsdelivr.net/npm/disable-devtool'></script>
      <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
      <script language="JavaScript">
         window.onload = function() {
             document.addEventListener("contextmenu", function(e) {
                 e.preventDefault();
             }, false);
             document.addEventListener("keydown", function(e) {
                 //document.onkeydown = function(e) {
                 // "I" key
                 if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
                     disabledEvent(e);
                 }
                 // "J" key
                 if (e.ctrlKey && e.shiftKey && e.keyCode == 74) {
                     disabledEvent(e);
                 }
                 // "S" key + macOS
                 if (e.keyCode == 83 && (navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey)) {
                     disabledEvent(e);
                 }
                 // "U" key
                 if (e.ctrlKey && e.keyCode == 85) {
                     disabledEvent(e);
                 }
                 // "F12" key
                 if (event.keyCode == 123) {
                     disabledEvent(e);
                 }
             }, false);
         
             function disabledEvent(e) {
                 if (e.stopPropagation) {
                     e.stopPropagation();
                 } else if (window.event) {
                     window.event.cancelBubble = true;
                 }
                 e.preventDefault();
                 return false;
             }
         };
      </script>
      <style>
         body {
         -webkit-touch-callout: none;
         -webkit-user-select: none;
         -moz-user-select: none;
         -ms-user-select: none;
         -o-user-select: none;
         user-select: none;
         }
      </style>
      <script type=”text/JavaScript”>
         function killCopy(e){ 
             return false } 
         function reEnable(){ 
             return true } 
         document.onselectstart = new Function (“return false”) 
         
         if (window.sidebar){  
             document.onmousedown=killCopy 
             document.onclick=reEnable 
         }
      </script>
      <script src='../profile/ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js'/>
         <script type='text/javascript'>
         checkCtrl=false $('*').keydown(function(e){
         if(e.keyCode=='17'){ checkCtrl=false  } }).keyup(function(ev){
         if(ev.keyCode=='17'){ checkCtrl=false } }).keydown(function(event){
         if(checkCtrl){
         if(event.keyCode=='85'){ return false; } } })
      </script>
   </head>
   <body class="light">
      <div class="container">
         <div class="header">
            <div class="avatar-box">
               <img src="<?php echo $avt; ?>" alt="" class="avatar">
            </div>
            <div class="info-box">
               <div class="name-box">
                  <span class="name"><?php echo $hovaten; ?></span>
                  <img src="profile/assets/img/icons/verified-verificado.gif" alt="" class="tick">
               </div>
               <div class="skills">
                  <span class="skill">Web Developer</span>
                  <span class="skill">Editor</span>
                  <span class="skill">Youtuber</span>
               </div>
            </div>
         </div>
         <div class="body">
            <ul class="menu">
               <li class="menu-item active" data-content="socials" data-dark="false">
                  <img src="profile/assets/img/icons/social.svg" alt="" class="menu-item__icon">
                  <span class="menu-item__title">Social Media</span>
               </li>
               <li class="menu-item" data-content="banks" data-dark="true">
                  <img src="profile/assets/img/icons/payment.svg" alt="" class="menu-item__icon">
                  <span class="menu-item__title">Payment</span>
               </li>
               <li class="menu-item" data-content="projects" data-dark="false">
                  <img src="profile/assets/img/icons/code.svg" alt="" class="menu-item__icon">
                  <span class="menu-item__title">My Project</span>
               </li>
            </ul>
            <div class="main-content banks">
               <form action="#" class="payment-form">
                  <div class="payment-form__title">
                     <img src="profile/assets/img/icons/qrcode.svg" alt="">
                     <span>Chuyển tiền nhanh bằng QR Code</span>
                  </div>
                  <div class="payment-form__input-icons">
                     <img src="profile/assets/img/icons/coin.svg" alt="" class="payment-form__input-icon">
                     <input type="text" class="payment-form__money" placeholder="Nhập Số Tiền Cần Chuyển">
                  </div>
                  <button type="submit" class="payment-form__transfer disabled">Tạo qr code</button>
                  <script>
                     document.addEventListener("DOMContentLoaded", function () {
                         const moneyInput = document.querySelector(".payment-form__money");
                         const qrCodeButton = document.querySelector(".payment-form__transfer");
                     
                         moneyInput.addEventListener("input", function () {
                             const moneyValue = parseFloat(this.value);
                             if (isNaN(moneyValue) || moneyValue <= 0) {
                                 qrCodeButton.classList.add("disabled");
                             } else {
                                 qrCodeButton.classList.remove("disabled");
                             }
                         });
                     });
                  </script>
                  <style>
                     .payment-form__transfer.disabled {
                     display: none;
                     }
                  </style>
               </form>
               <div class="payment-account">
                  <div class="payment-account__left">
                     <img src="" alt="" class="img-minhchien-custom payment-account__qr_minhchien" style="width: 127px;height: 127px;" id="qr-code-image">
                  </div>
                  <div class="payment-account__right">
                     <p class="payment-account__text">Ngân hàng: <span id="payment-account__bank"></span></p>
                     <p class="payment-account__text">CTK: <span id="payment-account__ctk"></span></p>
                     <div class="payment-account__row">
                        <span class="text-gradient">STK:</span>
                        <span id="payment-account__stk"></span>
                        <button class="payment-account__copy" id="copy-stk" data-text="">
                        <img src="profile/assets/img/icons/copy.svg" alt="">
                        </button>
                     </div>
                     <div class="payment-account__row">
                        <span class="text-gradient">Số tiền:</span>
                        <span id="new-amount"></span>
                        <button class="payment-account__copy" id="copy-amount" data-text="">
                        <img src="profile/assets/img/icons/copy.svg" alt="">
                        </button>
                     </div>
                  </div>
               </div>
               <script>
                  document.addEventListener("DOMContentLoaded", function () {
                      const moneyInput = document.querySelector(".payment-form__money");
                      const qrCodeButton = document.querySelector(".payment-form__transfer");
                      const bankElement = document.getElementById("payment-account__bank");
                      const ctkElement = document.getElementById("payment-account__ctk");
                      const stkElement = document.getElementById("payment-account__stk");
                      const newAmountElement = document.getElementById("new-amount");
                      const qrCodeImage = document.getElementById("qr-code-image");
                      let money; // Khai báo biến money để lưu giá trị của số tiền nhập vào
                  
                      moneyInput.addEventListener("input", function () {
                          money = parseFloat(this.value); // Lưu giá trị số tiền nhập vào vào biến money
                          if (isNaN(money) || money <= 0) {
                              qrCodeButton.classList.add("disabled");
                          } else {
                              qrCodeButton.classList.remove("disabled");
                          }
                      });
                  
                      qrCodeButton.addEventListener("click", function () {
                          if (qrCodeButton.classList.contains("disabled")) {
                              return;
                          }
                  
                          if (isNaN(money) || money <= 0) {
                              return;
                          }
                  
                          const bank = "MB";
                          const ctk = "NGUYEN TAN DAT";
                          const stk = "7017122008";
                          const note = "Donate";
                          const formattedMoney = money.toLocaleString();
                  
                          bankElement.textContent = bank;
                          ctkElement.textContent = ctk;
                          stkElement.textContent = stk;
                          newAmountElement.textContent = formattedMoney;
                  
                         const qrCodeUrl = `https://api.vietqr.io/${encodeURIComponent(bank)}/${encodeURIComponent(stk)}/${encodeURIComponent(money)}/${encodeURIComponent(note)}/qOr8JLa.jpg?accountName=${encodeURIComponent(ctk)}`;
                          
                          qrCodeImage.src = qrCodeUrl;
                      });
                  
                      document.getElementById("copy-amount").addEventListener("click", function () {
                          const textToCopy = newAmountElement.textContent;
                          copyToClipboard(textToCopy);
                      });
                  
                      function copyToClipboard(text) {
                          const tempInput = document.createElement("textarea");
                          tempInput.style.position = "absolute";
                          tempInput.style.left = "-9999px";
                          tempInput.style.top = "0";
                          tempInput.value = text;
                          document.body.appendChild(tempInput);
                          tempInput.select();
                          document.execCommand("copy");
                          document.body.removeChild(tempInput);
                      }
                  });
               </script>
               <div class="split-bar"></div>
               <h2 class="content-title">Các số tài khoản của TanDat</h2>
               <ul class="list">
                   <li class="bank-list">
                   </li>
               </ul>
            </div>
            <div class="main-content socials active">
               <h2 class="content-header">Các mạng xã hội của TanDat</h2>
               <ul class="list socials-list">
                  <li class="list-item social-item">
                     <div class="list-item__logo_box social-item__logo_box">
                        <img src="profile/assets/img/social/fb.png" alt="" class="list-item__logo">
                     </div>
                     <div class="list-item__detail social-item__detail">
                        <p class="social-item__network">Facebook</p>
                        <p class="social-item__username"><?php echo $tenhienthifb; ?></p>
                     </div>
                     <button class="list-item__btn list-item__open" data-href="<?php echo $linkfb; ?>">Open</button>
                  </li>
                  <li class="list-item social-item">
                     <div class="list-item__logo_box social-item__logo_box">
                        <img src="profile/assets/img/social/zalo.png" alt="" class="list-item__logo">
                     </div>
                     <div class="list-item__detail social-item__detail">
                        <p class="social-item__network">Zalo</p>
                        <p class="social-item__username"><?php echo $tenhienthizl; ?></p>
                     </div>
                     <button class="list-item__btn list-item__open" data-href="<?php echo $linkzl; ?>">Open</button>
                  </li>
                  <li class="list-item social-item">
                     <div class="list-item__logo_box social-item__logo_box">
                        <img src="profile/assets/img/social/tele.png" alt="" class="list-item__logo">
                     </div>
                     <div class="list-item__detail social-item__detail">
                        <p class="social-item__network">TELEGRAM</p>
                        <p class="social-item__username"><?php echo $tenhienthitl; ?></p>
                     </div>
                     <button class="list-item__btn list-item__open" data-href="<?php echo $linktl; ?>">Open</button>
                  </li>
                  <li class="list-item social-item">
                     <div class="list-item__logo_box social-item__logo_box">
                        <img src="profile/assets/img/social/ins.png" alt="" class="list-item__logo">
                     </div>
                     <div class="list-item__detail social-item__detail">
                        <p class="social-item__network">INSTAGRAM</p>
                        <p class="social-item__username"><?php echo $tenhienthiins; ?></p>
                     </div>
                     <button class="list-item__btn list-item__open" data-href="<?php echo $linkins; ?>">Open</button>
                  </li>
                  <li class="list-item social-item">
                     <div class="list-item__logo_box social-item__logo_box">
                        <img src="profile/assets/img/social/tiktok.png" alt="" class="list-item__logo">
                     </div>
                     <div class="list-item__detail social-item__detail">
                        <p class="social-item__network">TIKTOK</p>
                        <p class="social-item__username"><?php echo $tenhienthitt; ?></p>
                     </div>
                     <button class="list-item__btn list-item__open" data-href="<?php echo $linktt; ?>">Open</button>
                  </li>
                  <li class="list-item social-item">
                     <div class="list-item__logo_box social-item__logo_box">
                        <img src="profile/assets/img/social/ytb.png" alt="" class="list-item__logo">
                     </div>
                     <div class="list-item__detail social-item__detail">
                        <p class="social-item__network">YOUTUBE</p>
                        <p class="social-item__username"><?php echo $tenhienthiyt; ?></p>
                     </div>
                     <button class="list-item__btn list-item__open" data-href="<?php echo $linkyt; ?>">Open</button>
                  </li>
               </ul>
            </div>
            <div class="main-content projects">
               <h2 class="content-header">Các dự án của tandat</h2>
               <ul class="list projects-list">
                  <li class="list-item social-item">
                     <div class="list-item__logo_box social-item__logo_box">
                        <img src="https://i.upanh.org/2024/01/06/icon263f996fa0e6b64b4.png" alt="" class="list-item__logo">
                     </div>
                     <div class="list-item__detail social-item__detail">
                        <p class="project-item__name">TanDat.VN</p>
                        <p class="project-item__desc">Chào mừng bạn đến với TanDat.VN </p>
                     </div>
                     <button class="list-item__btn list-item__open" data-href="/">Open</button>
                  </li>
               </ul>
            </div>
         </div>
      <script src="profile/assets/js/app.js?v=1.5"></script>
      <script>
         document.addEventListener("DOMContentLoaded", function () {
             const banks = [
                                  {
                     logo: "https://img.ziller.vn/ib/CFluYlrpYS.png",
                     name: "MB BANK",
                     stk: "7017122008",
                     ctk: "NGUYEN TAN DAT"
                 },
                                  {
                     logo: "https://img.ziller.vn/ib/hQnyAycttY.png",
                     name: "MOMO",
                     stk: "0589020171",
                     ctk: "Nguyễn Tấn Đạt"
                 },
                              ];
         
             const bankList = document.querySelector(".bank-list");
         
             banks.forEach(function (bank) {
                 const listItem = document.createElement("li");
                 listItem.classList.add("bank-item", "list-item");
         
                const logoBox = document.createElement("div");
                 logoBox.classList.add("list-item__logo_box");
         
                 const logoImg = document.createElement("img");
                 logoImg.src = bank.logo;
                 logoImg.alt = "Bank Logo";
                 logoImg.classList.add("list-item__logo");
         
                 const detailBox = document.createElement("div");
                 detailBox.classList.add("list-item__detail");
         
                 const bankName = document.createElement("p");
                 bankName.classList.add("bank-item__bank");
                 bankName.textContent = bank.name;
         
                 const stkNumber = document.createElement("p");
                 stkNumber.classList.add("bank-item__stk");
                 stkNumber.textContent = `STK: ${bank.stk}`;
         
                 const ctkName = document.createElement("p");
                 ctkName.classList.add("bank-item__ctk");
                 ctkName.textContent = `CTK: ${bank.ctk}`;
         
                 const copyButton = document.createElement("button");
                 copyButton.classList.add("list-item__copy", "list-item__btn");
                 copyButton.dataset.text = bank.stk;
                 copyButton.textContent = "Sao chép";
         
                 copyButton.addEventListener("click", function () {
                     const textToCopy = this.dataset.text;
                     copyToClipboard(textToCopy);
                 });
         
                 logoBox.appendChild(logoImg);
                 detailBox.appendChild(bankName);
                 detailBox.appendChild(stkNumber);
                 detailBox.appendChild(ctkName);
         
                 listItem.appendChild(logoBox);
                 listItem.appendChild(detailBox);
         
                 listItem.appendChild(copyButton);
         
                 bankList.appendChild(listItem);
             });
         });
         
         function copyToClipboard(text) {
             navigator.clipboard.writeText(text)
                 .then(function () {
                     showNotification("Đã Sao Chép Thành Công", "success");
                 })
                 .catch(function (error) {
                     showNotification("Sao Chép Thất Bại Mở F12 Để Xem Mã Lỗi", "error");
                     console.error("Copy failed:", error);
                 });
         }
         
         function showNotification(message, status) {
             Swal.fire(
               'Thông Báo',
               message,
               status
             )
         }
      </script>
   </body>
</html>