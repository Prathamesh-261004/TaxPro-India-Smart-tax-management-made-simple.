<!DOCTYPE html>
<html>
<head>
<title>FAQ - TaxPro India</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f6f8; padding:20px; }
h2 { text-align:center; }
.faq-container { max-width:700px; margin:auto; }
.faq-item { background:#fff; margin-bottom:10px; border-radius:5px; padding:15px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
.question { cursor:pointer; font-weight:bold; }
.answer { display:none; margin-top:10px; color:#555; }
</style>
<script>
function toggleAnswer(id) {
    var ans = document.getElementById(id);
    ans.style.display = ans.style.display === "block" ? "none" : "block";
}
</script>
</head>
<body>
<h2>❓ Frequently Asked Questions</h2>
<div class="faq-container">
    <div class="faq-item">
        <div class="question" onclick="toggleAnswer('a1')">How do I request a tax filing service?</div>
        <div class="answer" id="a1">Go to the Services page, select your desired service, and click 'Request Now'.</div>
    </div>
    <div class="faq-item">
        <div class="question" onclick="toggleAnswer('a2')">Are my documents safe?</div>
        <div class="answer" id="a2">Yes, we use secure encrypted storage and SSL for all file transfers.</div>
    </div>
    <div class="faq-item">
        <div class="question" onclick="toggleAnswer('a3')">How can I download my tax reports?</div>
        <div class="answer" id="a3">Go to the 'Download Reports' page from your dashboard after login.</div>
    </div>
</div>
</body>
</html>
