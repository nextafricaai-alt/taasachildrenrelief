#!/usr/bin/env bash
# Upload public/ over FTPS. Used by .github/workflows/deploy.yml.
# Needs HOST, LOGIN (user:password) and SERVER_DIR. DRY_RUN=true only lists the files.
# It never deletes anything on the server.
set -euo pipefail
cd "$(dirname "$0")/../public"

# index.php goes last, so visitors never get pages whose files have not arrived yet.
mapfile -t files < <(find . -type f ! -path ./index.php ! -path './app/data/*' ! -path './assets/img/uploads/*' | sed 's|^\./||' | sort)
files+=(index.php)

if [ "${DRY_RUN:-false}" = true ]; then
  printf '%s\n' "${files[@]}"
  echo "::notice::Test only: ${#files[@]} files would be uploaded"
  exit 0
fi

args=()
for file in "${files[@]}"; do
  args+=(-T "$file" "ftp://$HOST/${SERVER_DIR#./}$file")
done

# One command, so every file shares one connection and one login.
curl -sS --fail-early --ssl-reqd --ftp-create-dirs --connect-timeout 20 --max-time 120 \
  --retry 3 --retry-all-errors --retry-delay 3 ${CURL_EXTRA:-} -u "$LOGIN" "${args[@]}"
echo "::notice::Uploaded ${#files[@]} files"
