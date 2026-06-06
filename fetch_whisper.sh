#!/bin/sh
set -e
echo "Adding whisper.cpp as submodule into vendor/whisper.cpp"
git submodule add https://github.com/ggerganov/whisper.cpp.git vendor/whisper.cpp || true
git submodule update --init --recursive vendor/whisper.cpp
echo "Submodule initialized. To build, see WHISPER_INTEGRATION.md"
