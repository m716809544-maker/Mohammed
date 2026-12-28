$(document).ready(function () {

  $("#hideBtn").click(function () { $(".course-line").hide(400); });
  $("#showBtn").click(function () { $(".course-line").show(400); });
  $("#toggleBtn").click(function () { $("#specialLine").toggle(400); });

  $("#colorBtn").click(function () {
    $(".course-line").css({ "color": "#ffb340", "font-weight": "bold" });
  });

  $("#fadeBtn").click(function () { $("#effectBox").fadeToggle(500); });
  $("#slideBtn").click(function () { $("#effectBox").slideToggle(500); });
  $("#animateBtn").click(function () {
    $("#effectBox").animate({ opacity: 0.45, fontSize: "22px" }, 900)
                   .animate({ opacity: 1, fontSize: "16px" }, 900);
  });
  $("#stopBtn").click(function () { $("#effectBox").stop(true, false); });

  $("#mouseBox").mouseenter(function () {
    $(this).text("دخلت الفأرة إلى الصندوق (mouseenter).");
  });
  $("#mouseBox").mouseleave(function () {
    $(this).text("غادرت الفأرة الصندوق (mouseleave).");
  });
  $("#mouseBox").dblclick(function () {
    $(this).text("نقرت نقرًا مزدوجًا (dblclick).");
  });

  $("#liveText").keyup(function () {
    const typed = $(this).val().trim();
    $("#livePreview").text(typed === "" ? "" : "أنت تكتب: " + typed);
  });

  $("#sectionSelect").change(function () {
    $("#formResult").text("اخترت القسم: " + ($(this).val() || "لا شيء"));
  });
  $("#visitorName").focus(function () { $(this).css("background-color", "#2a2113"); });
  $("#visitorName").blur(function () { $(this).css("background-color", "#121317"); });
  $("#miniForm").submit(function (event) {
    event.preventDefault();
    const name = $("#visitorName").val().trim();
    $("#formResult").text(name === "" ? "اكتب اسمك قبل الإرسال." : "تم استقبال النموذج، أهلًا " + name + ".");
  });

  $("#textBtn").click(function () {
    $("#domText").text("تم تغيير هذا النص باستخدام دالة text().");
  });
  $("#htmlBtn").click(function () {
    $("#domText").html("تم إدراج <strong>نص عريض</strong> و <u>خط تحتي</u> باستخدام html().");
  });
  $("#valBtn").click(function () {
    $("#domResult").text("قيمة الحقل هي: " + $("#valInput").val());
  });
  $("#attrBtn").click(function () {
    $("#domText").attr("title", "عنوان أضيف باستخدام attr()");
    $("#domResult").text("تمت إضافة title للفقرة.");
  });

  $("#classBtn").click(function () {
    $("#domText").toggleClass("highlight");
  });

  $("#addItemBtn").click(function () {
    const name = $("#newItem").val().trim();
    if (name === "") { alert("اكتب اسم الدورة أو المنتج أولًا."); return; }
    $("#coursesList").append("<li>" + $("<div>").text(name).html() +
      ' <button class="remove-item">حذف</button></li>');
    $("#newItem").val("");
  });
  $("#coursesList").on("click", ".remove-item", function () {
    $(this).parent().fadeOut(300, function () { $(this).remove(); });
  });

  $("#loadBtn").click(function () {
    $("#infoBox").load("info.txt", function (response, status) {
      if (status === "error") {
        $("#infoBox").text("تعذّر تحميل info.txt.");
      }
    });
  });
});
