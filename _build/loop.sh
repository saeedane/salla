#!/bin/bash
# كرر التشغيل وأضف stub لأي دالة غير معرّفة
cd "$(dirname "$0")"
for i in $(seq 1 150); do
  out=$(THEME_DIR="$THEME_DIR" OUT_DIR="$OUT_DIR" php "${1:-build.php}" 2>&1)
  fn=$(echo "$out" | grep -o "Call to undefined function [A-Za-z0-9_\\\\]*" | head -1 | sed 's/.*function //')
  if [ -z "$fn" ]; then echo "$out" | head -20; break; fi
  fn=${fn#\\}
  if [[ "$fn" == *\\* ]]; then echo "namespaced: $fn"; break; fi
  echo "<?php function $fn(){return '';}" > stubs/$fn.php
  echo "stub $fn"
done
