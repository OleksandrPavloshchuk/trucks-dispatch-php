#!/bin/bash

set -x

JSON=$(printf '{"name":"%s","capacity":%f}' "$1" "$2")

curl -X POST \
  -H "Content-Type: application/json" \
  -d $JSON \
 http://localhost:8180/api/new-truck.php