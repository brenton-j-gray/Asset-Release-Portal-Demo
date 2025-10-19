#!/usr/bin/env hhvm
<?hh
function validate_asset(dict<string, mixed> $a): bool {
  $required = vec['name','objectKey','status','version'];
  foreach ($required as $k) {
    if (!C\contains_key($a, $k)) return false;
  }
  return true;
}

<<__EntryPoint>>
function main(): void {
  $json = file_get_contents('php://stdin');
  $data = json_decode($json, true);
  if (!is_dict($data) || !validate_asset(dict($data))) {
    fwrite(STDERR, "invalid asset\n"); exit(1);
  }
  echo "ok\n";
}
