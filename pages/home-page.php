<?php
/* Template Name:  الرئيسية */
get_header();
?>

    <!-- Start Main -->
    <main>
        <div class="container">
          <div class="main-content">
            <h1 class="main-title">
              ﻣﻌﺴـــــــﻜﺮ اﻷﻣـــﻦ اﻟﺴــــﻴﺒﺮاﻧﻲ
              <span>CyberSecurity Bootcamp</span>
            </h1>
            <div class="main-img">
              <div class="img-holder">
                <img
                  loading="lazy"
                  src="<?php echo get_img_file('main'); ?>"
                  alt="main"
                  class="img-contain"
                />
              </div>
            </div>
          </div>
        </div>
      </main>
      <!-- End Main -->

      <!-- Start Items -->
      <section class="items-section">
        <div class="container">
          <h2 class="section-title">ﻣﺎذا ﺗﺘﻌﻠﻢ ﻓﻲ اﻟﻤﻌﺴﻜﺮ</h2>
          <div class="items-list">
            <div class="feature-item">
              <h3 class="item-title">CompTIA Network+</h3>
              <div class="item-body">
                <div class="item-head">
                  <div class="item-img">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('item1'); ?>"
                      alt="item"
                      class="img-contain"
                    />
                  </div>
                  <span class="item-number">01</span>
                </div>
                <div class="item-desc">
                  <ul>
                    <li>مفاهيم الشبكات (OSI MODEL, TCP/IP)</li>
                    <li>الأجهزة والبروتوكولات (ROUTER, SWITCH, FIREWALL)</li>
                    <li>المنافذ والخدمات الأساسية (FTP, HTTP, DNS)</li>
                    <li>مفاهيم الشبكات السحابية</li>
                    <li>تصميم الشبكات وأنواع التوصيلات</li>
                    <li>أمان الشبكات، العناوين، (VPN)</li>
                    <li>استكشاف الأخطاء وإصلاحها في الشبكات</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="feature-item">
              <h3 class="item-title">CompTIA Linux+</h3>
              <div class="item-body">
                <div class="item-head">
                  <div class="item-img">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('item2'); ?>"
                      alt="item"
                      class="img-contain"
                    />
                  </div>
                  <span class="item-number">02</span>
                </div>
                <div class="item-desc">
                  <ul>
                    <li>أساسيات أوامر لينكس وإدارة النظام</li>
                    <li>إدارة المستخدمين والصلاحيات</li>
                    <li>تحرير الملفات ومعالجة النصوص</li>
                    <li>التعامل مع الخدمات والعمليات</li>
                    <li>الجدار الناري في لينكس (IPTABLES, FIREWALLD)</li>
                    <li>النسخ الاحتياطي وضغط الملفات</li>
                    <li>تحليل السجلات وتأمين النظام</li>
                    <li>مقدمة في اختبار اختراق تطبيقات الويب</li>
                    <li>تحليل متقدم لثغرات الويب (SQLI, XSS, CRF)</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="feature-item">
              <h3 class="item-title">CompTIA Security+</h3>
              <div class="item-body">
                <div class="item-head">
                  <div class="item-img">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('item3'); ?>"
                      alt="item"
                      class="img-contain"
                    />
                  </div>
                  <span class="item-number">03</span>
                </div>
                <div class="item-desc">
                  <ul>
                    <li>مفاهيم الأمان العامة (CIA TRIAD)</li>
                    <li>تهديدات وهجمات إلكترونية (PHISHING, MALWARE, DDOS)</li>
                    <li>أمن الشبكات والهوية</li>
                    <li>التحكم في الوصول والمصادقة</li>
                    <li>إدارة الحوادث والاستجابة</li>
                    <li>التشفير وحماية البيانات</li>
                    <li>الحوكمة وإدارة المخاطر والامتثال</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="feature-item">
              <h3 class="item-title">eJPT - Junior Penetration Tester</h3>
              <div class="item-body">
                <div class="item-head">
                  <div class="item-img">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('item4'); ?>"
                      alt="item"
                      class="img-contain"
                    />
                  </div>
                  <span class="item-number">04</span>
                </div>
                <div class="item-desc">
                  <ul>
                    <li>مقدمة في الأمن السيبراني</li>
                    <li>جمع المعلومات وتحليل الشبكات</li>
                    <li>استغلال الثغرات (FTP, SMB, SSH)</li>
                    <li>هجمات الويب (XSS, SQLI)</li>
                    <li>POST-EXPLOITATION ورفع الامتيازات</li>
                    <li>استخدام أدوات مثل (METASPLOIT و BURP SUITE)</li>
                    <li>تحليل واستكشاف الأنظمة (WINDOWS & LINUX)</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="feature-item">
              <h3 class="item-title">
                eWPTX - Advanced Web Penetration Testing
              </h3>
              <div class="item-body">
                <div class="item-head">
                  <div class="item-img">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('item5'); ?>"
                      alt="item"
                      class="img-contain"
                    />
                  </div>
                  <span class="item-number">05</span>
                </div>
                <div class="item-desc">
                  <ul>
                    <li>مقدمة في اختبار اختراق تطبيقات الويب</li>
                    <li>تحليل متقدم للثغرات (SQLI, XSS, CSRF)</li>
                    <li>تجاوز المصادقة والجلسات</li>
                    <li>
                      الحقن عبر البروتوكولات (HTTP SMUGGLING, HEADER INJECTION)
                    </li>
                    <li>ثغرات (WEBSOCKETS و JSON و API)</li>
                    <li>BYPASSING WAFS AND FILTERS</li>
                    <li>POST-EXPLOITATION لتطبيقات الويب</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- End Items -->

      <!-- Start Details -->
      <section class="details-section">
        <div class="container">
          <h2 class="section-title">ﺗﻔﺎﺻﻴﻞ اﻟﻤﻌﺴﻜﺮ</h2>
          <div class="details-content">
            <div class="details-items">
              <div class="details-line">
                <div class="details-item">
                  <span class="item-icon">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('calendar'); ?>"
                      alt="icon"
                      class="img-contain"
                    />
                  </span>
                  <p class="item-title">
                    ﺑـﺪﺍﻳــــــﺔ ﻣــــﻦ<br />
                    2025/09/01
                  </p>
                </div>

                <div class="details-item">
                  <span class="item-icon">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('clock'); ?>"
                      alt="icon"
                      class="img-contain"
                    />
                  </span>
                  <p class="item-title">
                    ﻣـــﺪﺓ ﺍﻟﻤﻌﻜـــﺴﺮ<br />
                    12 أسبوع
                  </p>
                </div>

                <div class="details-item">
                  <span class="item-icon">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('course'); ?>"
                      alt="icon"
                      class="img-contain"
                    />
                  </span>
                  <p class="item-title">
                    ﺗﻘــــﺪﻳﻢ ﺍﻟـــــﺪﻭﺭﺓ<br />
                    حضوري - عن بُعد
                  </p>
                </div>

                <div class="details-item time">
                  <span class="item-icon">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('clock'); ?>"
                      alt="icon"
                      class="img-contain"
                    />
                  </span>
                  <p class="item-title">
                    من 03:00pm إلى 06:00pm<br />
                    من 07:00pm إلى 10:00pm
                  </p>
                </div>
              </div>

              <div class="details-line">
                <div class="details-item">
                  <span class="item-icon">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('list'); ?>"
                      alt="icon"
                      class="img-contain"
                    />
                  </span>
                  <p class="item-title">
                    المعسكر لا يتضمن<br />
                    اختبارات دولية
                  </p>
                </div>

                <div class="details-item">
                  <span class="item-icon">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('medal'); ?>"
                      alt="icon"
                      class="img-contain"
                    />
                  </span>
                  <p class="item-title">
                    شهادات حضورية<br />
                    معتمدة
                  </p>
                </div>

                <div class="details-item reserve">
                  <span class="item-icon">
                    <img
                      loading="lazy"
                      src="<?php echo get_img_file('reserve'); ?>"
                      alt="icon"
                      class="img-contain"
                    />
                  </span>
                  <p class="item-title">
                    حجز المقعد<br />
                    <span>
                      <strong>100</strong>
                      <img src="<?php echo get_img_file('sar'); ?>" alt="currency" />
                      <small>
                        (يتم استكمال باقي مبلغ المعسكر بعد حضور أول محاضرة)
                      </small>
                    </span>
                  </p>
                </div>
              </div>
            </div>

            <div class="details-price">
              <h4 class="price-title">سعر المعسكر</h4>
              <div class="price-card">
                <span class="old-price">
                  <del>7000</del>
                  <img src="<?php echo get_img_file('sar'); ?>" alt="currency" />
                </span>
                <span class="current-price">
                  <strong>4300</strong>
                  <img src="<?php echo get_img_file('sar'); ?>" alt="currency" />
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- End Details -->

      <!-- Start Form -->
      <section class="form-section">
        <div class="container">
          <a
            href="#!"
            download
            class="download-btn section-title"
            target="_blank"
          >
            ﺗﺤﻤﻴﻞ ﻣﺤﺎور اﻟﻤﻌﺴﻜﺮ
          </a>
          <form class="contact-form">
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label"> اﻻﺳﻢ اﻟﺮﺑﺎﻋﻲ اﻟﻜﺎﻣﻞ </label>
                <div class="input-content">
                  <input type="text" class="form-control" name="name" />
                </div>
              </div>
              <div class="form-group">
                <label class="form-label"> اﻟﺒﺮﻳﺪ اﻻﻟﻜﺘﺮوﻧﻲ </label>
                <div class="input-content">
                  <input type="email" class="form-control" name="email" />
                </div>
              </div>
              <div class="form-group">
                <label class="form-label"> اﻟﻤﺆﻫﻞ اﻟﻌﻠﻤﻲ </label>
                <div class="input-content">
                  <select class="form-control" name="education">
                    <option value="جامعي">جامعي</option>
                    <option value="ﺛﺎﻧﻮي">ﺛﺎﻧﻮي</option>
                    <option value="دبلوم">دبلوم</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label"> رﻗﻢ اﻟﺠﻮال </label>
                <div class="input-content">
                  <input type="tel" class="form-control" name="telephone" />
                </div>
              </div>
              <div class="form-group">
                <label class="form-label"> ﺣﻀﻮر اﻟﺪورة </label>
                <div class="input-content">
                  <select class="form-control" name="mode">
                    <option value="اوﻧﻼﻳﻦ (ﻋﻦ ﺑﻌﺪ)">اوﻧﻼﻳﻦ (ﻋﻦ ﺑﻌﺪ)</option>
                    <option value="حضوري">حضوري</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">موعد الدورة</label>
                <div class="input-content">
                  <select class="form-control" name="time">
                    <option value="من 03:00pm إلى 06:00pm">
                      من 03:00pm إلى 06:00pm
                    </option>
                    <option value="من 07:00pm إلى 10:00pm">
                      من 07:00pm إلى 10:00pm
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <button type="button" class="submit-btn" id="openModalBtn">
              ﺗﺴﺠﻴﻞ
            </button>
          </form>
        </div>
      </section>
      <!-- End Form -->

<?php get_footer(); ?>