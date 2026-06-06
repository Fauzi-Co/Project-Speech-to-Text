#!/usr/bin/env sh
set -e
# Usage: run_whisper.sh /path/to/audio [path/to/model]

AUDIO_FILE="$1"
MODEL_FILE="$2"

if [ -z "$AUDIO_FILE" ]; then
  echo "Usage: $0 /path/to/audio [path/to/model]" >&2
  exit 2
fi

if [ ! -f "$AUDIO_FILE" ]; then
  echo "Audio file not found: $AUDIO_FILE" >&2
  exit 3
fi

# prefer built binary locations
EXE="vendor/whisper.cpp/main"
if [ ! -x "$EXE" ]; then
  EXE="vendor/whisper.cpp/build/main"
fi

if [ ! -x "$EXE" ]; then
  echo "whisper executable not found. Build whisper.cpp first. Checked: vendor/whisper.cpp/main and vendor/whisper.cpp/build/main" >&2
  exit 4
fi

# default model path: look for common filenames inside vendor/whisper.cpp/models or expect user to pass
if [ -z "$MODEL_FILE" ]; then
  if [ -f "vendor/whisper.cpp/models/ggml-small.bin" ]; then
    MODEL_FILE="vendor/whisper.cpp/models/ggml-small.bin"
  else
    echo "Model not specified and no default model found. Pass model path as second argument." >&2
    exit 5
  fi
fi

echo "Invoking: $EXE -m $MODEL_FILE -f $AUDIO_FILE"
exec "$EXE" -m "$MODEL_FILE" -f "$AUDIO_FILE"
