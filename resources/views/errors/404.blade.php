<!doctype html>
<title>Page Working...</title>
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
<style>
  html, body { padding: 0; margin: 0; width: 100%; height: 100%; }
  * {box-sizing: border-box;}
  body { text-align: center; padding: 0; background: #3b3ed6; color: #fff; font-family: Open Sans; }
  h1 { font-size: 50px; font-weight: 100; text-align: center;}
  body { font-family: Open Sans; font-weight: 100; font-size: 20px; color: #fff; text-align: center; display: -webkit-box; display: -ms-flexbox; display: flex; -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center; -webkit-box-align: center; -ms-flex-align: center; align-items: center;}
  article { display: block; width: 700px; padding: 50px; margin: 0 auto; }
  a { color: #fff; font-weight: bold;}
  a:hover { text-decoration: none; }
  svg { width: 75px; margin-top: 1em; }
</style>

<article>
    <div style="text-align:center;">
        <h1 style="font-size:120px;margin:0 0 .2em;letter-spacing:6px;line-height:1">404</h1>

        <svg viewBox="0 0 64 64" role="img" aria-label="magnifier" style="width:96px;height:96px;margin:0.6em auto 0.8em;display:block;opacity:.95">
            <circle cx="27" cy="27" r="14" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M41 41 L56 56" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
            <path d="M22 22 L32 14" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity=".9"/>
        </svg>

        <p style="margin:0 0 1.2em;font-size:20px;opacity:.98;">
            Oops — the page you’re looking for can’t be found.<br>
            It may have been moved or deleted.
        </p>

        <div>
            <a href="javascript:history.back()" style="display:inline-block;margin:0 .5em;padding:10px 18px;border-radius:999px;background:#ffffff;color:#3b3ed6;text-decoration:none;font-weight:700;box-shadow:0 8px 20px rgba(0,0,0,.12);">← Go back</a>
            <a href="{{ url('/') }}" style="display:inline-block;margin:0 .5em;padding:10px 18px;border-radius:999px;background:transparent;border:2px solid rgba(255,255,255,.18);color:#fff;text-decoration:none;font-weight:700;">Home</a>
        </div>

        <p style="margin-top:1.2em;opacity:.85;font-size:14px;">
            If you believe this is an error, please contact the site administrator.
        </p>
    </div>
</article>

{{-- <script type="text/javascript">
   setInterval(function() {

    }, 2000);

    setTimeout(function() {
        document.location.href = "{{ url()->previous() }}";

    }, 2000);
</script> --}}

