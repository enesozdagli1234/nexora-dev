document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("projectContactForm");
  const alertBox = document.getElementById("formAlert");
  const fullNameInput = document.getElementById("fullName");
  const emailInput = document.getElementById("emailAddress");
  const messageInput = document.getElementById("messageBox");
  const header = document.querySelector(".site-header");

  // 1. DOM Etkileşimi: Kaydırma (Scroll) sırasında header gölgesi
  window.addEventListener("scroll", () => {
    if (window.scrollY > 40) {
      header.style.boxShadow = "0 10px 30px rgba(0, 0, 0, 0.4)";
    } else {
      header.style.boxShadow = "none";
    }
  });

  // 2. DOM Etkileşimi: Mesaj kutusu altına canlı karakter sayacı ekle
  if (messageInput) {
    const counter = document.createElement("small");
    counter.className = "d-block text-end text-muted-slate mt-1";
    counter.style.fontFamily = "'JetBrains Mono', monospace";
    counter.textContent = "0 / 10+ characters";
    messageInput.parentNode.appendChild(counter);

    messageInput.addEventListener("input", () => {
      const len = messageInput.value.trim().length;
      counter.textContent = `${len} characters`;
      counter.style.color = len >= 10 ? "#10b981" : "#94a3b8";
    });
  }

  // Hata / Uyarı gösterme yardımcı fonksiyonu
  function showAlert(message, type = "danger") {
    alertBox.textContent = message;
    alertBox.className = `alert alert-${type} mb-4`;
  }

  // 3. Anlık Form Doğrulama (Sunucuya gitmeden önce)
  if (form) {
    form.addEventListener("submit", (event) => {
      const fullName = fullNameInput.value.trim();
      const email = emailInput.value.trim();
      const message = messageInput.value.trim();
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (fullName.length < 3) {
        event.preventDefault();
        showAlert("Lütfen en az 3 karakterden oluşan geçerli bir ad soyad girin.");
        fullNameInput.focus();
        return;
      }

      if (!emailRegex.test(email)) {
        event.preventDefault();
        showAlert("Lütfen geçerli bir e-posta adresi girin (örn: ad@ornek.com).");
        emailInput.focus();
        return;
      }

      if (message.length < 10) {
        event.preventDefault();
        showAlert("Proje detayları en az 10 karakter olmalıdır.");
        messageInput.focus();
        return;
      }

      // Tüm kontroller geçerse alert kutusunu gizle ve POST işlemine izin ver
      alertBox.className = "alert d-none mb-4";
    });
  }
});