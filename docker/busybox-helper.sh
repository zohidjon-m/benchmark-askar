run_busybox() {
  bb_root=/usr/local/busybox
  bb_bin="$bb_root/busybox"
  bb_lib="$bb_root/lib"

  for loader in "$bb_lib"/ld-linux-*.so.*; do
    if [ -x "$loader" ]; then
      "$loader" --library-path "$bb_lib" "$bb_bin" "$@"
      return $?
    fi
  done

  "$bb_bin" "$@"
}
