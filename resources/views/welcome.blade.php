{{-- Load the Nuxt frontend entry point --}}
<?php 
if (file_exists(public_path('index.html'))) {
    $html = file_get_contents(public_path('index.html'));
    
    $script = '
<script>
window.onerror = function(message, source, lineno, colno, error) {
    var errDiv = document.createElement("div");
    errDiv.style.position = "fixed";
    errDiv.style.top = "0";
    errDiv.style.left = "0";
    errDiv.style.width = "100%";
    errDiv.style.height = "100%";
    errDiv.style.backgroundColor = "rgba(15, 23, 42, 0.95)";
    errDiv.style.color = "#f8fafc";
    errDiv.style.padding = "40px";
    errDiv.style.zIndex = "999999";
    errDiv.style.fontFamily = "monospace";
    errDiv.style.fontSize = "14px";
    errDiv.style.overflow = "auto";
    
    var html = "<h1 style=\'color:#ef4444;margin-top:0;\'>🛑 Client-Side Javascript Error Detected</h1>";
    html += "<p><strong>Message:</strong> " + message + "</p>";
    html += "<p><strong>Source:</strong> " + source + " (Line: " + lineno + ", Col: " + colno + ")</p>";
    if (error && error.stack) {
        html += "<p><strong>Stack Trace:</strong></p>";
        html += "<pre style=\'background:#1e293b;padding:15px;border-radius:6px;overflow-x:auto;\'>" + error.stack + "</pre>";
    }
    errDiv.innerHTML = html;
    document.body.appendChild(errDiv);
    return false;
};

window.addEventListener("unhandledrejection", function(event) {
    var message = event.reason ? (event.reason.message || event.reason) : "Promise rejection";
    var stack = event.reason && event.reason.stack ? event.reason.stack : "";
    
    var errDiv = document.createElement("div");
    errDiv.style.position = "fixed";
    errDiv.style.top = "0";
    errDiv.style.left = "0";
    errDiv.style.width = "100%";
    errDiv.style.height = "100%";
    errDiv.style.backgroundColor = "rgba(15, 23, 42, 0.95)";
    errDiv.style.color = "#f8fafc";
    errDiv.style.padding = "40px";
    errDiv.style.zIndex = "999999";
    errDiv.style.fontFamily = "monospace";
    errDiv.style.fontSize = "14px";
    errDiv.style.overflow = "auto";
    
    var html = "<h1 style=\'color:#ef4444;margin-top:0;\'>🛑 Unhandled Promise Rejection Detected</h1>";
    html += "<p><strong>Message:</strong> " + message + "</p>";
    if (stack) {
        html += "<p><strong>Stack Trace:</strong></p>";
        html += "<pre style=\'background:#1e293b;padding:15px;border-radius:6px;overflow-x:auto;\'>" + stack + "</pre>";
    }
    errDiv.innerHTML = html;
    document.body.appendChild(errDiv);
});
</script>';

    if (strpos($html, '<head>') !== false) {
        $html = str_replace('<head>', '<head>' . $script, $html);
    } else {
        echo $script;
    }
    
    echo $html;
} else {
    echo "Frontend entry point (index.html) not found. Please ensure the frontend is built.";
}
?>
