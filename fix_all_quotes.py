"""
Scan ALL blade files for broken mixed-quote patterns caused by
our previous color replacement scripts, and fix them all.
"""
import os, re

VIEWS_DIR = r'c:\Users\RIDHO ALFATHAN\Downloads\project cindy TA\assestreq-backend BARU\resources\views'

def fix_quotes(content):
    # Fix: "#xxxxxx' -> '#xxxxxx'  (double-open, single-close)
    content = re.sub(r'"(#[0-9a-fA-F]{6})\'', r"'\1'", content)
    # Fix: "#xxxxxx;' -> '#xxxxxx;'
    content = re.sub(r'"(#[0-9a-fA-F]{6};)\'', r"'\1'", content)
    # Fix: "#xxxxxx ..." inside ternary -> '#xxxxxx ...'
    # e.g. ? "#059669' : '#dc2626'  =>  ? '#059669' : '#dc2626'
    content = re.sub(r'(\?\s*)"(#[0-9a-fA-F]{6}[^\']*?)\'', r"\1'\2'", content)
    content = re.sub(r'(:\s*)"(#[0-9a-fA-F]{6}[^\']*?)\'', r"\1'\2'", content)
    # Fix background ternary with mixed quotes
    content = re.sub(r'"(#[0-9a-fA-F]{6}[^\'<>{}\n]{0,30})\'', r"'\1'", content)
    return content

total_fixed = 0
all_broken = []

for root, dirs, files in os.walk(VIEWS_DIR):
    for fname in files:
        if not fname.endswith('.blade.php'):
            continue
        fpath = os.path.join(root, fname)
        try:
            c = open(fpath, encoding='utf-8-sig').read()
        except:
            continue
        
        # Check for broken patterns
        if re.search(r'"#[0-9a-fA-F]{6}[^"]*\'', c):
            rel = os.path.relpath(fpath, VIEWS_DIR)
            orig = c
            c = fix_quotes(c)
            if c != orig:
                open(fpath, 'w', encoding='utf-8').write(c)
                total_fixed += 1
                # Show what was fixed
                lines = orig.split('\n')
                for i, line in enumerate(lines, 1):
                    if re.search(r'"#[0-9a-fA-F]{6}[^"]*\'', line):
                        all_broken.append(f"  Fixed {rel} L{i}: {line.strip()[:90]}")

if all_broken:
    print(f"Fixed {total_fixed} files with {len(all_broken)} broken quote patterns:\n")
    for b in all_broken:
        print(b)
else:
    print(f"Fixed {total_fixed} files. No additional broken patterns found.")

# Final verification
print("\n--- Final scan ---")
remaining = []
for root, dirs, files in os.walk(VIEWS_DIR):
    for fname in files:
        if not fname.endswith('.blade.php'): continue
        fpath = os.path.join(root, fname)
        c = open(fpath, encoding='utf-8-sig', errors='ignore').read()
        if re.search(r'"#[0-9a-fA-F]{6}[^"]*\'', c):
            lines = c.split('\n')
            for i, line in enumerate(lines,1):
                if re.search(r'"#[0-9a-fA-F]{6}[^"]*\'', line):
                    rel = os.path.relpath(fpath, VIEWS_DIR)
                    remaining.append(f"  {rel} L{i}: {line.strip()[:90]}")

if not remaining:
    print("ALL CLEAN - No broken quote patterns remain")
else:
    print(f"Still broken ({len(remaining)}):")
    for r in remaining:
        print(r)
