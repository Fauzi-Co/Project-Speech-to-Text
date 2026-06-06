param(
  [Parameter(Mandatory=$true)][string]$AudioPath,
  [string]$ModelPath
)

if (-not (Test-Path $AudioPath)) {
  Write-Error "Audio file not found: $AudioPath"
  exit 3
}

$possible = @("vendor/whisper.cpp/main.exe","vendor/whisper.cpp/main","vendor/whisper.cpp/build/main.exe","vendor/whisper.cpp/build/main")
$exe = $possible | Where-Object { Test-Path $_ } | Select-Object -First 1
if (-not $exe) {
  Write-Error "whisper executable not found. Build whisper.cpp first. Checked common paths."
  exit 4
}

if (-not $ModelPath) {
  $default = "vendor/whisper.cpp/models/ggml-small.bin"
  if (Test-Path $default) { $ModelPath = $default } else {
    Write-Error "Model not specified and no default model found. Pass -ModelPath"
    exit 5
  }
}

Write-Host "Invoking: $exe -m $ModelPath -f $AudioPath"
& $exe -m $ModelPath -f $AudioPath
