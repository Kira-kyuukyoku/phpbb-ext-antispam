#!/bin/sh
# Runs every quality check in parallel, in a single container; prints only what failed.
mkdir -p .cache/check
for check in cs stan deptrac rector test; do
	( composer "$check" > ".cache/check/$check" 2>&1; echo $? > ".cache/check/$check.exit" ) &
done
wait
status=0
for check in cs stan deptrac rector test; do
	if [ "$(cat ".cache/check/$check.exit")" = 0 ]; then
		echo "ok   $check"
	else
		echo "FAIL $check"; tail -60 ".cache/check/$check"; status=1
	fi
done
grep -a 'Tests:\|OK (' .cache/check/test
exit $status
