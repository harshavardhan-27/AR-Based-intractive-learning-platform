const fs = require('fs');
const path = require('path');

const viewsDir = 'C:\\Users\\Siddhu\\AR-PROJECT\\resources\\views';

function walk(dir) {
    let results = [];
    const list = fs.readdirSync(dir);
    list.forEach(file => {
        const filepath = path.join(dir, file);
        const stat = fs.statSync(filepath);
        if (stat && stat.isDirectory()) {
            results = results.concat(walk(filepath));
        } else if (file.endsWith('.blade.php')) {
            results.push(filepath);
        }
    });
    return results;
}

const files = walk(viewsDir);
files.forEach(filepath => {
    const relativePath = path.relative(viewsDir, filepath);
    const content = fs.readFileSync(filepath, 'utf8');
    const lines = content.split('\n');
    lines.forEach((line, idx) => {
        if (line.includes('button') || line.includes('btn') || line.includes('href') || line.includes('class=')) {
            console.log(`${relativePath}:${idx + 1}: ${line.trim()}`);
        }
    });
});
