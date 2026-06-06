Write-Host "Adding whisper.cpp as submodule into vendor/whisper.cpp"
try {
    git submodule add https://github.com/ggerganov/whisper.cpp.git vendor/whisper.cpp
} catch {
    Write-Host "Submodule add may already exist; attempting update"
}
git submodule update --init --recursive vendor/whisper.cpp
Write-Host "Submodule initialized. See WHISPER_INTEGRATION.md for build steps."
