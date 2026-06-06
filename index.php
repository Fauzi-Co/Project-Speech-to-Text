<?php
// Simple scaffold: frontend UI for recording audio (Bootstrap)
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Text-to-Voice — Recorder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container py-5">
      <h1 class="mb-4">Recorder</h1>

      <div id="alert" class="alert d-none" role="alert"></div>

      <div class="mb-3">
        <button id="btnRecord" class="btn btn-primary">Record</button>
        <button id="btnStop" class="btn btn-secondary" disabled>Stop</button>
        <button id="btnSend" class="btn btn-success" disabled>Send</button>
      </div>

      <div class="mb-3">
        <audio id="player" controls class="w-100" hidden></audio>
      </div>

      <div class="small text-muted">Status: <span id="status">idle</span></div>
    </div>

    <script>
    // Minimal MediaRecorder scaffold. This is a frontend-only starting point.
    (function(){
      const btnRecord = document.getElementById('btnRecord');
      const btnStop = document.getElementById('btnStop');
      const btnSend = document.getElementById('btnSend');
      const statusEl = document.getElementById('status');
      const player = document.getElementById('player');
      const alertEl = document.getElementById('alert');

      let mediaRecorder, chunks = [];

      function showStatus(s){ statusEl.textContent = s; }
      function showAlert(msg, cls='info'){
        alertEl.className = 'alert alert-' + cls;
        alertEl.textContent = msg;
        alertEl.classList.remove('d-none');
        setTimeout(()=> alertEl.classList.add('d-none'), 4000);
      }

      btnRecord.addEventListener('click', async ()=>{
        try{
          const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
          mediaRecorder = new MediaRecorder(stream);
          chunks = [];
          mediaRecorder.ondataavailable = e => chunks.push(e.data);
          mediaRecorder.onstop = ()=>{
            const blob = new Blob(chunks, { type: 'audio/webm' });
            player.src = URL.createObjectURL(blob);
            player.hidden = false;
            btnSend.disabled = false;
          };
          mediaRecorder.start();
          btnRecord.disabled = true; btnStop.disabled = false; showStatus('recording');
        }catch(err){ showAlert('Cannot access microphone: ' + err.message, 'danger'); }
      });

      btnStop.addEventListener('click', ()=>{
        if(mediaRecorder && mediaRecorder.state !== 'inactive') mediaRecorder.stop();
        btnRecord.disabled = false; btnStop.disabled = true; showStatus('stopped');
      });

      btnSend.addEventListener('click', async ()=>{
        if(!player.src){ showAlert('No recording to send', 'warning'); return; }
        showStatus('sending');
        btnSend.disabled = true;
        // Send to backend endpoint '/upload.php'
        try{
          const response = await fetch(player.src);
          const blob = await response.blob();
          const fd = new FormData();
          fd.append('file', blob, 'recording.webm');
          const res = await fetch('upload.php', { method: 'POST', body: fd });
          if(res.ok) showAlert('Upload successful', 'success'); else showAlert('Upload failed', 'danger');
          showStatus('idle');
        }catch(e){ showAlert('Upload error: ' + e.message, 'danger'); showStatus('error'); }
        btnSend.disabled = false;
      });

    })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
