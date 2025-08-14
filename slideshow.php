<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Slideshow Buku Tamu</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>html,body{height:100%}</style>
</head>
<body class="bg-black text-white h-full">
  <div class="h-full w-full flex items-center justify-center p-6">
    <div id="slide" class="w-full max-w-4xl"></div>
  </div>

  <script>
    let items = [], idx = 0, timer;

    async function fetchData(){
      const r = await fetch('api/list.php');
      items = await r.json();
      if(!items.length) {
        document.getElementById('slide').innerHTML = '<div class="text-center text-slate-300">Belum ada entri…</div>';
        return;
      }
      idx = 0;
      show();
    }

    function show(){
      if(!items.length) return;
      const it = items[idx % items.length];
      let media = '';

      // Gunakan media_data langsung (base64) dari API
      if (it.media_type === 'image' && it.media_data) {
        media = `<img src="${it.media_data}" class="w-full max-h-[65vh] object-contain rounded-xl mb-4">`;
      } 
      else if (it.media_type === 'video' && it.media_data) {
        media = `<video src="${it.media_data}" class="w-full rounded-xl mb-4" autoplay muted loop></video>`;
      } 
      else if (it.media_type === 'audio' && it.media_data) {
        media = `<div class="mb-4"><audio src="${it.media_data}" controls class="w-full"></audio></div>`;
      }

      document.getElementById('slide').innerHTML = `
        <div class="p-6 bg-white/5 backdrop-blur rounded-2xl shadow-xl">
          ${media}
          <div class="text-2xl font-bold">${it.name}</div>
          <div class="text-slate-300 mt-2 whitespace-pre-line">${it.message ?? ''}</div>
          <div class="text-sm text-slate-400 mt-1">${it.created_at}</div>
        </div>
      `;

      idx++;
      clearTimeout(timer);
      timer = setTimeout(show, 5000);
    }

    fetchData();
    setInterval(fetchData, 20000);
  </script>
</body>
</html>
