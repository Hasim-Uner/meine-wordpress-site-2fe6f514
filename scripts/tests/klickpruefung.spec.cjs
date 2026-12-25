const { test, expect } = require('@playwright/test');
const path = require('node:path');
const { execFileSync } = require('node:child_process');

// Die Klickprüfung läuft von Hand gegen echte Seiten. Hier nur: Ist sie noch scharf?
test('klickprüfung findet jeden absichtlich eingebauten Fehler', () => {
  test.setTimeout(90000);
  const skript = path.resolve(__dirname, '../klickpruefung.cjs');
  const ausgabe = execFileSync(process.execPath, [skript, '--selbsttest'], { encoding: 'utf8' });
  expect(ausgabe.match(/alle 11 Fehler gefunden/g)).toHaveLength(2);
});
