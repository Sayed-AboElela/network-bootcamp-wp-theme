
      <!-- Start Footer -->
      <footer>
        <div class="container">
          <p class="copytights">ﺣﻘﻮق اﻟﻨﺸﺮ © 2025, مسارتك</p>
        </div>
      </footer>
      <a href="#!" target="_blank" class="float-whats">
        <img src="<?php echo get_img_file('whats'); ?>" class="img-contain" />
      </a>
      <!-- End Footer -->
    <!-- </div> -->

    <div id="successModal" class="modal">
      <div class="modal-overlay"></div>
      <div class="modal-content">
        <span class="closeBtn"
          ><img loading="lazy" src="<?php echo get_img_file('close'); ?>" alt=""
        /></span>
        <div class="modal-body">
          <div class="modal-icon">
            <img
              loading="lazy"
              src="<?php echo get_img_file('success'); ?>"
              alt="success"
              class="img-contain"
            />
          </div>
          <h2 class="modal-title">تم تسجيل طلبك بنجاح</h2>
          <p class="modal-desc">سنقوم بالتواصل معك في أقرب وقت ممكن</p>
          <button type="button" class="modal-btn">عودة</button>
        </div>
      </div>
    </div>

    <script>
      const modal = document.getElementById("successModal");
      const openBtn = document.getElementById("openModalBtn");
      const closeBtn = document.querySelector(".closeBtn");
      const backBtn = document.querySelector(".modal-btn");
      const overlay = document.querySelector(".modal-overlay");

      const openModal = () => {
        modal.classList.add("active");
      };

      const closeModal = () => {
        modal.classList.remove("active");
      };

      openBtn.onclick = openModal;
      closeBtn.onclick = closeModal;
      backBtn.onclick = closeModal;
      overlay.onclick = closeModal;
    </script>