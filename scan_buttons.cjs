const fs = require('fs');
const path = require('path');

const filepath = 'C:\\Users\\Siddhu\\AR-PROJECT\\routes\\web.php';
const content = fs.readFileSync(filepath, 'utf8');
const lines = content.split('\n');

let startLine = -1;
for (let i = 4129; i >= 0; i--) {
    if (lines[i].includes('Route::post') && lines[i].includes('translate')) {
        startLine = i + 1;
        break;
    }
}

console.log(`Route starts at line: ${startLine}`);
if (startLine !== -1) {
    for (let i = startLine - 1; i < startLine + 20; i++) {
        console.log(`  [${i + 1}] ${lines[i]}`);
    }
}
