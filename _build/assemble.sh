#!/bin/bash
# ينسخ أصول القالب إلى dist
source "$(dirname "$0")/env.sh"
S="$(cd "$(dirname "$0")" && pwd)"
mkdir -p $OUT_DIR/assets
cp -r $THEME_DIR/assets/css $THEME_DIR/assets/images $OUT_DIR/assets/ 2>/dev/null
mkdir -p $OUT_DIR/assets/js $OUT_DIR/assets/img
cp $THEME_DIR/assets/js/main.min.js $OUT_DIR/assets/js/
cp -r $S/assets/img/* $OUT_DIR/assets/img/
cp $S/static-store.js $OUT_DIR/assets/js/ 2>/dev/null
cp $S/static-overrides.css $OUT_DIR/assets/css/ 2>/dev/null
cp $S/jquery.min.js $OUT_DIR/assets/js/ 2>/dev/null
cp $S/favicon.svg $OUT_DIR/assets/img/favicon.svg 2>/dev/null
