 // عند تحميل الصفحة
// document.addEventListener('DOMContentLoaded', function() {
//     const loader = document.getElementById('loader');
//     const lastVisit = localStorage.getItem('lastVisit');
//     const today = new Date().toDateString();
    
//     if (!lastVisit || lastVisit !== today) {
//         loader.classList.remove('hidden');
        
//         localStorage.setItem('lastVisit', today);
        
//         setTimeout(() => {
//             loader.classList.add('hidden');
//         }, 5000);
//     } else {
//         loader.classList.add('hidden');
//     }
// });

// function resetDemo() {
//     localStorage.removeItem('lastVisit');
//     location.reload();
// }

$(document).ready(function () {
  // website lang
  var bodyDir = $("body").css("direction");
  console.log(bodyDir);
  var dirAr;
  if (bodyDir == "rtl") {
    dirAr = true;
  } else {
    dirAr = false;
  }

    
// if ($('#video-loader').length > 0) {
//   const video = document.getElementById("loader-video");
//   const loader = document.getElementById("video-loader");

//   video.onended = function() {
//     loader.style.display = "none";
//   };
    
// }

  // make navbar fixed while scrolling
  window.addEventListener("scroll", () =>
    document.getElementById("mainNav").classList.toggle("fixed", window.scrollY > 40)
  );

  // Scroll to the top of the page
  window.addEventListener('scroll', () => {
    document.getElementById('scrollUp').style.display = window.scrollY > 300 ? 'flex' : 'none';
  });

  // CSS class name for dark theme
  const darkTheme = "dark-theme";

  const darkThemeSetUp = () => {
    if (getCurrentTheme() === "dark") {
      document.getElementById("toggleBtn").checked = true;
    } else {
      document.getElementById("toggleBtn").checked = false;
    }
  };



  const getCurrentTheme = () =>
    document.body.classList.contains(darkTheme) ? "dark" : "light";

  //   Get user's theme preference from local storage
  const selectedTheme = localStorage.getItem("selected-theme");
  if (selectedTheme === "dark") {
    document.body.classList[selectedTheme === "dark" ? "add" : "remove"](
      darkTheme
    );
    darkThemeSetUp();
  }

  const themeButton = document.getElementById("toggleBtn");
  themeButton.addEventListener("change", () => {
    document.body.classList.toggle(darkTheme);
    localStorage.setItem("selected-theme", getCurrentTheme());
    darkThemeSetUp();
    $('#themeIcon').toggleClass("bi-cloud-moon bi-brightness-high");
  });

  // toggle password type
  $('.pass').click(function () {
    $(this).children('i').toggleClass("bi-unlock bi-lock");
    var pass = $(this).closest('.input-group').find('input')[0];
    console.log(pass);
    if (pass.type == "password") {
      pass.setAttribute("type", "text");
    } else {
      pass.setAttribute("type", "password");
    }
  })

  // verification code OTP
  // تعديل الكود ليعمل مع الكلاسات بدلاً من المعرفات
document.querySelectorAll('.verification-input').forEach(container => {
    const inputs = Array.from(container.children);
    
    function getFirstEmptyIndex() {
        return inputs.findIndex((input) => input.value === "");
    }
    
    inputs.forEach((input, i) => {
        input.addEventListener("keydown", (e) => {
            if (e.key === "Backspace") {
                if (input.value === "" && i > 0) {
                    inputs[i - 1].value = "";
                    inputs[i - 1].focus();
                }

                for (let j = i; j < inputs.length; j++) {
                    let value = inputs[j + 1] ? inputs[j + 1].value : "";
                    inputs[j].setRangeText(value, 0, 1, "start");
                }
            }

            if (e.key === "ArrowLeft" && i > 0) {
                inputs[i - 1].focus();
            }

            if (e.key === "ArrowRight" && i < inputs.length - 1) {
                inputs[i + 1].focus();
            }
        });

        input.addEventListener("input", (e) => {
            input.value = "";

            const start = getFirstEmptyIndex();
            inputs[start].value = e.data;

            if (start + 1 < inputs.length) inputs[start + 1].focus();
        });

        input.addEventListener("paste", (e) => {
            e.preventDefault();

            const text = (e.clipboardData || window.clipboardData).getData("text");
            const firstEmpty = getFirstEmptyIndex();
            const start = firstEmpty !== -1 ? Math.min(i, firstEmpty) : i;

            for (let i = 0; start + i < inputs.length && i < text.length; i++) {
                inputs[start + i].value = text.charAt(i);
            }

            inputs[Math.min(start + text.length, inputs.length - 1)].focus();
        });

        input.addEventListener("focus", () => {
            const start = getFirstEmptyIndex();
            if (start !== -1 && i > start) inputs[start].focus();
        });
    });
});
  
  
  // carousels
  // السلايدر الرئيسي
  $(".outer-carousel").owlCarousel({
    nav: false,
    dots: false,
    responsiveClass: true,
    margin: 16,
    rtl: dirAr,
    responsive: {
      0: {
        items: 1,
        stagePadding: 16,
      },
      578: {
        items: 2,
        stagePadding: 50,
      },
      992: {
        items: 3
      }
    }
  });

  // السلايدر الداخلي
  $(".inner-carousel").each(function () {
    $(this).owlCarousel({
      nav: false,
      dots: true,
      loop: false,
      margin: 1,
      rtl: dirAr,
      items: 1
    });
  });

  $(".inner-carousel").on("touchstart mousedown pointerdown", function (e) {
    e.stopPropagation();
  });

  $(".review .owl-carousel").owlCarousel({
    nav: false,
    loop: false,
    dots: true,
    responsiveClass: true,
    margin: 16,
    rtl: dirAr,
    responsive: {
      0: {
        items: 1,
        stagePadding: 50,
      },
      578: {
        items: 2,
        stagePadding: 50,
      },
      992: {
        items: 3
      }
    }
  });

  $(".blogs .owl-carousel").owlCarousel({
    nav: false,
    dots: false,
    loop: false,
    responsiveClass: true,
    margin: 16,
    rtl: dirAr,
    responsive: {
      0: {
        items: 1
      },
      578: {
        items: 2,
        stagePadding: 50,
      },
      992: {
        items: 3
      }
    }
  });

  // stadium slider carousel
  $(".slider .owl-carousel").owlCarousel({
    nav: true,
    navText:['<i class="fa-solid fa-chevron-right"></i>','<i class="fa-solid fa-chevron-left"></i>'],
    dots: false,
    loop: false,
    margin: 1,
    rtl: dirAr,
    items: 1
  });

  // upload file or image
  $(".file-input").change(function () {
    const fileInput = $(this).find('[type="file"]')[0];
    const label = $(this).find("[data-js-label]")[0];
    console.log($(fileInput).val());
    if (!$(fileInput).val()) return;
    var value = $(fileInput)
      .val()
      .replace(/^.*[\\\/]/, "");
    $(label).html(value);
  });

  $(".fav").click(function () {
    $(this).find("i").toggleClass("bi-heart bi-heart-fill");
  });

  // profile nav responsive
  $("#profile_nav").click(function () {
    $(".profile-nav").toggleClass("Pnav-toggle");
  });
  $(".profile-header .btn-close").click(function () {
    $(".profile-nav").toggleClass("Pnav-toggle");
  });

  // upload and preview multiple images such as dropzone
  function ImgUpload() {
    var imgWrap = "";
    var imgArray = [];

    $('.upload__inputfile').each(function () {
      $(this).on('change', function (e) {
        imgWrap = $(this).closest('.upload__box').find('.upload__img-wrap');
        var maxLength = $(this).attr('data-max_length');

        var files = e.target.files;
        var filesArr = Array.prototype.slice.call(files);
        var iterator = 0;
        filesArr.forEach(function (f, index) {

          if (!f.type.match('image.*')) {
            return;
          }

          if (imgArray.length > maxLength) {
            return false
          } else {
            var len = 0;
            for (var i = 0; i < imgArray.length; i++) {
              if (imgArray[i] !== undefined) {
                len++;
              }
            }
            if (len > maxLength) {
              return false;
            } else {
              imgArray.push(f);

              var reader = new FileReader();
              reader.onload = function (e) {
                var html = `
                <div class="col">
                    <div class='upload__img-box'>
                        <div 
                        data-number='${$(".upload__img-close").length}' 
                        data-file='${f.name}' 
                        class='img-bg'>
                            <div class='upload__img-close'></div>
                            <img src='${e.target.result}'>
                        </div>
                    </div>
                </div>`;
                imgWrap.append(html);
                iterator++;
              }
              reader.readAsDataURL(f);
            }
          }
          console.log(imgArray)
        });
      });
    });

    $(document).on('click', ".upload__img-close", function (e) {
      var inputElement = $('.upload__inputfile')[0];

      // Select the image to be deleted.
      var fileName = $(this).parent().data("file");

      // Create a DataTransfer object to save new files after deletion
      var dt = new DataTransfer();

      // Update the array with the specified file deleted
      imgArray = imgArray.filter(file => file.name !== fileName);

      // Update input[type=file] with remaining files.
      for (var i = 0; i < inputElement.files.length; i++) {
        if (inputElement.files[i].name !== fileName) {
          dt.items.add(inputElement.files[i]);
        }
      }

      // Reset files to input[type=file]
      inputElement.files = dt.files;

      // Remove item from UI
      $(this).closest('.col').remove();

      console.log("remaining files :", imgArray);
    });

  }
  ImgUpload()

  // upload profile pic 
  if ($(".profile-pic").length > 0) {
    const imgDiv = document.querySelector(".profile-pic");
    const img = document.querySelector("#photo");
    const file = document.querySelector("#file");
    const uploadBtn = document.querySelector("#uploadBtn");

    //when we choose a pic to upload

    file.addEventListener("change", function () {
      const choosedFile = this.files[0];
      if (choosedFile) {
        const reader = new FileReader();
        reader.addEventListener("load", function () {
          img.setAttribute("src", reader.result);
        });
        reader.readAsDataURL(choosedFile);
        $('.profile-pic .save_img').css("opacity", 1);
      }
    });
  }

//   $('select').select2();
  
  AOS.init({
    duration: 1000
  });
  
  if ($('#rihalSVG').length > 0) {
      gsap.registerPlugin(ScrollTrigger);
    
      // sample path points in screen coordinates and map steps by screen center
      function computeStepFractions_byScreen(svgEl, pathEl, stepEls) {
        const total = pathEl.getTotalLength();
        const samples = [];
        const stepPx = 3; // دقة العيّنة (كل 3px) — قلل لزيادة الدقة
        const svgPoint = svgEl.createSVGPoint();
        const screenCTM = svgEl.getScreenCTM();
    
        for (let L = 0; L <= total; L += stepPx) {
          const p = pathEl.getPointAtLength(L);
          svgPoint.x = p.x;
          svgPoint.y = p.y;
          const sp = svgPoint.matrixTransform(screenCTM);
          samples.push({ L, x: sp.x, y: sp.y });
        }
    
        const fractions = [];
        stepEls.forEach((el) => {
          const rect = el.getBoundingClientRect();
          const cx = rect.left + rect.width / 2;
          const cy = rect.top + rect.height / 2;
          let best = { L: 0, d: Infinity };
          for (const s of samples) {
            const dx = s.x - cx,
              dy = s.y - cy;
            const d = dx * dx + dy * dy;
            if (d < best.d) best = { L: s.L, d };
          }
          fractions.push(Math.min(1, Math.max(0, best.L / total)));
        });
    
        return fractions;
      }
    
      function initAnimation() {
        // cleanup previous
        ScrollTrigger.getAll().forEach((t) => t.kill());
        gsap.killTweensOf("#marker");
    
        const svg = document.getElementById("rihalSVG");
        const isMobile = window.matchMedia("(max-width:992px)").matches;
    
        const animPath = isMobile
          ? document.getElementById("straightAnim")
          : document.getElementById("curvedAnim");
        const basePath = isMobile
          ? document.getElementById("straightBase")
          : document.getElementById("curvedBase");
        const stepGroup = isMobile
          ? document.getElementById("straightSteps")
          : document.getElementById("curvedSteps");
    
        // ensure base dashed
        basePath.setAttribute("stroke-dasharray", isMobile ? "20 20" : "30 30");
    
        // prepare animated stroke
        const length = animPath.getTotalLength();
        animPath.style.strokeDasharray = length;
        animPath.style.strokeDashoffset = length;
    
        // step elements (inner circles)
        const stepEls = Array.from(stepGroup.querySelectorAll(".stepInner"));
    
        // compute fractions (screen based)
        const fractions = computeStepFractions_byScreen(svg, animPath, stepEls);
    
        // START / END tuning to make animation start earlier and progress smoothly
        const svgRect = svg.getBoundingClientRect();
        const startStr = "top 80%"; // يبدأ مبكراً عندما يصل top الخاص بـ SVG إلى 80% من الڤيوبورت
        const desiredScroll = Math.max(
          svgRect.height + window.innerHeight * 0.6,
          window.innerHeight * 1.2
        );
        const endStr = "+=" + Math.round(desiredScroll);
        const scrubSmooth = 0.45; // قيمة التنعيم (0.45 يعطي إحساس سلس)
    
        // Main ScrollTrigger (onUpdate uses gsap.to smoothing)
        ScrollTrigger.create({
          trigger: svg,
          start: startStr,
          end: endStr,
          scrub: scrubSmooth,
          onUpdate(self) {
            const p = self.progress;
    
            // target offset and tween it for smoothing
            const targetOffset = length * (1 - p);
            gsap.to(animPath, {
              strokeDashoffset: targetOffset,
              duration: 0.28,
              ease: "power1.out",
              overwrite: true,
            });
    
            // move marker smoothly to point at progress
            const point = animPath.getPointAtLength(
              Math.max(0, Math.min(length, p * length))
            );
            gsap.to("#marker", {
              attr: { cx: point.x, cy: point.y },
              duration: 0.28,
              ease: "power2.out",
              overwrite: true,
            });
    
            // activate steps when passed
            stepEls.forEach((el, i) => {
              if (p + 0.01 >= fractions[i]) el.classList.add("active");
              else el.classList.remove("active");
            });
          },
        });
    
        // set initial marker pos at start of path
        const start = animPath.getPointAtLength(0);
        const marker = document.getElementById("marker");
        marker.setAttribute("cx", start.x);
        marker.setAttribute("cy", start.y);
      }
    
      // debounce resize & init
      let resizeTimer;
      window.addEventListener("load", () => {
        initAnimation();
        setTimeout(initAnimation, 120); // ensure fonts/layout settled
      });
      window.addEventListener("resize", () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(initAnimation, 160);
      });
  }


});
