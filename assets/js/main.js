// Chờ cho toàn bộ HTML tải xong
document.addEventListener("DOMContentLoaded", function () {
  // Tìm 2 thứ: cái nút và cái dropdown
  const genreButton = document.getElementById("genre-button");
  const genreDropdown = document.getElementById("genre-dropdown");

  // Chỉ chạy code nếu 2 thứ này tồn tại (để tránh lỗi)
  if (genreButton && genreDropdown) {
    // 1. Xử lý khi BẤM VÀO NÚT "Thể Loại"
    genreButton.addEventListener("click", function (event) {
      // Ngăn thẻ <a> nhảy lên đầu trang (vì href="#")
      event.preventDefault();

      // Lệnh quan trọng:
      // "toggle" class "hidden".
      // Nếu đang bị ẩn -> hiện ra. Nếu đang hiện -> ẩn đi.
      genreDropdown.classList.toggle("hidden");
    });

    // 2. Xử lý khi BẤM RA NGOÀI (để tắt dropdown)
    window.addEventListener("click", function (event) {
      // Nếu người dùng click...
      // VÀ nơi họ click KHÔNG PHẢI là cái nút
      // VÀ nơi họ click KHÔNG NẰM TRONG cái dropdown
      if (
        !genreButton.contains(event.target) &&
        !genreDropdown.contains(event.target)
      ) {
        // ... thì HÃY ẨN dropdown đi.
        genreDropdown.classList.add("hidden");
      }
    });
  }

  // ----------------------------------------------------
  // BƯỚC 19: CODE CHO NÚT "VỀ ĐẦU TRANG"
  // ----------------------------------------------------
  const backToTopButton = document.getElementById("back-to-top-button");

  if (backToTopButton) {
    // 1. Xử lý HIỆN/ẨN nút khi cuộn (scroll)
    window.addEventListener("scroll", function () {
      if (window.scrollY > 300) {
        // Nếu cuộn xuống hơn 300px
        backToTopButton.classList.remove("hidden");
        backToTopButton.classList.add("opacity-100");
      } else {
        // Nếu ở gần đầu trang
        backToTopButton.classList.remove("opacity-100");
        backToTopButton.classList.add("hidden");
      }
    });

    // 2. Xử lý khi BẤM vào nút
    backToTopButton.addEventListener("click", function (event) {
      // Ngăn thẻ <a> nhảy trang (vì href="#")
      event.preventDefault();

      // Cuộn lên đầu trang một cách mượt mà
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    });
  }

  // ----------------------------------------------------
  // BƯỚC 22: KHỞI ĐỘNG SWIPER SLIDER
  // ----------------------------------------------------

  // Tìm slider có class là '.main-slider' và khởi động nó
  const mainSlider = new Swiper(".main-slider", {
    loop: true, // Lặp vô tận
    autoplay: {
      delay: 4000, // Tự động trượt sau 4 giây
    },

    // Dấu chấm
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },

    // Mũi tên
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });

  // ----------------------------------------------------
  // BƯỚC 23: CODE CHO BANNER QUẢNG CÁO (MODAL)
  // ----------------------------------------------------
  const modalOverlay = document.getElementById("promo-modal-overlay");
  const modalContent = document.getElementById("promo-modal-content");
  const modalCloseButton = document.getElementById("promo-modal-close");

  // Chỉ chạy nếu các thành phần modal tồn tại
  if (modalOverlay && modalContent && modalCloseButton) {
    // Hàm để ĐÓNG modal
    function closeModal() {
      modalOverlay.classList.add("hidden");
      modalContent.classList.add("hidden");
    }

    // Hàm để MỞ modal
    function openModal() {
      modalOverlay.classList.remove("hidden");
      modalContent.classList.remove("hidden");
    }

    // 1. Xử lý đóng
    // Bấm nút "X"
    modalCloseButton.addEventListener("click", closeModal);
    // Bấm vào nền mờ (overlay)
    modalOverlay.addEventListener("click", closeModal);

    // 2. Xử lý mở (CHỈ MỞ 1 LẦN/NGÀY)
    // Lấy cookie 'promo_shown'
    const promoShown = document.cookie.includes("promo_shown=true");

    if (!promoShown) {
      // Nếu chưa xem (không có cookie)
      // Mở modal
      openModal();

      // Đặt cookie (hết hạn sau 1 ngày)
      let date = new Date();
      date.setTime(date.getTime() + 24 * 60 * 60 * 1000); // 1 ngày
      document.cookie =
        "promo_shown=true; expires=" + date.toUTCString() + "; path=/";
    }
    // Nếu đã xem (có cookie) -> không làm gì cả
  }
}); // Kết thúc DOMContentLoaded
