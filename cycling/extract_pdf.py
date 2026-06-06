import pathlib
import PyPDF2
p = pathlib.Path('TNE CET138 Full Stack Development Assignment 2 Student.pdf')
r = PyPDF2.PdfReader(p.open('rb'))
print('pages', len(r.pages))
for i, page in enumerate(r.pages, start=1):
    text = page.extract_text() or ''
    print(f"\n--- PAGE {i} ---\n")
    print(text[:3000])
