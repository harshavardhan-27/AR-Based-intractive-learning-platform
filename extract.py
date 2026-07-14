import re

pb_path = r"C:\Users\Siddhu\.gemini\antigravity\conversations\f4ed4345-ae43-40f3-a587-991b9e2287f5.pb"
with open(pb_path, 'rb') as f:
    data = f.read()

# Let's decode with utf-8, ignoring errors
text = data.decode('utf-8', errors='ignore')

# Let's search for "జ్యామితి విజువలైజేషన్" or similar
# Let's find all occurrences of "జ్యామితి" or "గమన నియమాలు"
telugu_chars = re.compile(r'[\u0c00-\u0c7f]+')

# Let's find where the mathematical Telugu block starts
# The user request starts with "ఇదిగో మీ **Mathematics AR Content మొత్తం తెలుగు అనువాదం**"
# Let's find "Mathematics AR Content"
start_idx = text.find("Mathematics AR Content")
if start_idx != -1:
    print(f"Found 'Mathematics AR Content' at index {start_idx}")
    # Let's print 25000 characters after it to see the full content
    segment = text[start_idx:start_idx+35000]
    with open('extracted_math_telugu.txt', 'w', encoding='utf-8') as out:
        out.write(segment)
    print("Wrote 35000 chars to extracted_math_telugu.txt")
else:
    print("Could not find 'Mathematics AR Content'")
