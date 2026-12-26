#!/usr/bin/env bash

set -x

curl -v \
	-X GET \
	http://localhost:8180/api/assignments.php
