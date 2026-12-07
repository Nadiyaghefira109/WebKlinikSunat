import os
import re
import zlib

class ReportPDFGenerator:
    def __init__(self, filename):
        self.filename = filename
        self.width = 595.28  # A4 width in pt
        self.height = 841.89 # A4 height in pt
        
        # Margins (approx 2.54cm left/right, 2.5cm top/bottom)
        self.margin_left = 65.0
        self.margin_right = 50.0
        self.margin_top = 65.0
        self.margin_bottom = 60.0
        self.printable_width = self.width - self.margin_left - self.margin_right
        
        self.pages = []         # list of list of drawing commands
        self.page_types = []    # 'cover', 'prelim', 'content'
        self.current_page = []
        self.current_type = 'content'
        self.y = self.height - self.margin_top

    def new_page(self, page_type='content'):
        if self.current_page or len(self.pages) == 0:
            if self.current_page:
                self.pages.append(self.current_page)
                self.page_types.append(self.current_type)
            self.current_page = []
        self.current_type = page_type
        self.y = self.height - self.margin_top

    def finish(self):
        if self.current_page:
            self.pages.append(self.current_page)
            self.page_types.append(self.current_type)
            self.current_page = []

    # --- Low-level PDF drawing commands ---
    def escape_pdf(self, text):
        # Sanitize and map characters to standard Windows-1252 / WinAnsi
        replacements = {
            '•': '\x95',
            '–': '-',
            '—': '-',
            '“': '"',
            '”': '"',
            '‘': "'",
            '’': "'",
            '…': '...',
            '→': '->',
            '←': '<-',
            '↔': '<->',
            '⇒': '=>',
            '•': '\x95',
        }
        for k, v in replacements.items():
            text = text.replace(k, v)
        return text.replace('\\', '\\\\').replace('(', '\\(').replace(')', '\\)')

    def draw_text(self, text, x, y, font='F1', size=10, color=(0.1, 0.1, 0.1)):
        t = self.escape_pdf(text)
        stream = f"BT /{font} {size:.1f} Tf {color[0]:.2f} {color[1]:.2f} {color[2]:.2f} rg {x:.2f} {y:.2f} Td ({t}) Tj ET"
        self.current_page.append(stream)

    def draw_line(self, x1, y1, x2, y2, width=0.5, color=(0.75, 0.75, 0.75)):
        stream = f"{color[0]:.2f} {color[1]:.2f} {color[2]:.2f} RG {width:.2f} w {x1:.2f} {y1:.2f} m {x2:.2f} {y2:.2f} l S"
        self.current_page.append(stream)

    def draw_rect(self, x, y, w, h, fill=None, stroke=None, stroke_width=0.5):
        parts = []
        if fill:
            parts.append(f"{fill[0]:.2f} {fill[1]:.2f} {fill[2]:.2f} rg")
        if stroke:
            parts.append(f"{stroke[0]:.2f} {stroke[1]:.2f} {stroke[2]:.2f} RG {stroke_width:.2f} w")
        parts.append(f"{x:.2f} {y:.2f} {w:.2f} {h:.2f} re")
        if fill and stroke:
            parts.append("B")
        elif fill:
            parts.append("f")
        elif stroke:
            parts.append("S")
        self.current_page.append("\n".join(parts))

    # --- Text Measurement & Word Wrapping ---
    def get_char_width(self, char, font='F1', size=10):
        scale = size / 1000.0
        if font in ('F4', 'F5'):  # Courier monospace
            return 600 * scale
        
        # Standard Helvetica width estimates
        code = ord(char)
        if char == ' ':
            return 278 * scale
        elif char in 'iIl1.,:;!\'|':
            return 278 * scale
        elif char in 'frt-()[]`':
            return 333 * scale
        elif char in 'abcdeghknopquvxyz0123456789':
            return 556 * scale
        elif char in 'ABCEFHIKLNOPRSTUVXYZ':
            return 667 * scale
        elif char in 'mw':
            return 722 * scale
        elif char in 'MW':
            return 833 * scale
        elif code > 127:
            return 556 * scale
        else:
            return 500 * scale

    def get_text_width(self, text, font='F1', size=10):
        return sum(self.get_char_width(c, font, size) for c in text)

    def wrap_text(self, text, max_width, font='F1', size=10):
        words = text.split(' ')
        lines = []
        current_line = []
        current_width = 0.0
        space_width = self.get_char_width(' ', font, size)

        for word in words:
            if not word:
                continue
            w_width = self.get_text_width(word, font, size)
            if current_line and (current_width + space_width + w_width > max_width):
                lines.append(' '.join(current_line))
                current_line = [word]
                current_width = w_width
            else:
                if current_line:
                    current_width += space_width + w_width
                else:
                    current_width = w_width
                current_line.append(word)

        if current_line:
            lines.append(' '.join(current_line))
        return lines

    # --- High-level Content Rendering ---
    def check_space(self, needed_height):
        if self.y - needed_height < self.margin_bottom:
            self.new_page(self.current_type)

    def add_heading(self, text, level):
        clean_text = re.sub(r'[*_#`]', '', text).strip()
        
        if level == 1:
            # Bab Heading: New page
            self.new_page('content')
            self.y -= 10
            # Center title
            lines = clean_text.split('\n') if '\n' in clean_text else [clean_text]
            for line in lines:
                w = self.get_text_width(line, 'F2', 14)
                x = self.margin_left + (self.printable_width - w) / 2.0
                self.draw_text(line, x, self.y, 'F2', 14, (0.05, 0.15, 0.35))
                self.y -= 18
            self.y -= 8
            self.draw_line(self.margin_left + 40, self.y + 4, self.margin_left + self.printable_width - 40, self.y + 4, 1.0, (0.1, 0.4, 0.7))
            self.y -= 15
            
        elif level == 2:
            self.check_space(45)
            self.y -= 12
            self.draw_text(clean_text, self.margin_left, self.y, 'F2', 12, (0.08, 0.2, 0.45))
            self.y -= 5
            self.draw_line(self.margin_left, self.y, self.margin_left + self.printable_width, self.y, 0.5, (0.8, 0.85, 0.9))
            self.y -= 10
            
        elif level == 3:
            self.check_space(35)
            self.y -= 10
            self.draw_text(clean_text, self.margin_left, self.y, 'F2', 11, (0.1, 0.1, 0.2))
            self.y -= 8
            
        elif level == 4:
            self.check_space(25)
            self.y -= 8
            self.draw_text(clean_text, self.margin_left, self.y, 'F2', 10, (0.2, 0.2, 0.2))
            self.y -= 6

    def add_paragraph(self, text, indent=0.0):
        # Format text stripping bold/italic symbols for rendering
        clean_text = text.replace('**', '').replace('*', '').replace('`', '')
        lines = self.wrap_text(clean_text, self.printable_width - indent, 'F1', 10)
        
        line_height = 13.5
        for line in lines:
            self.check_space(line_height)
            self.draw_text(line, self.margin_left + indent, self.y, 'F1', 10, (0.15, 0.15, 0.15))
            self.y -= line_height
        self.y -= 4

    def add_bullet(self, text, bullet_char='•', indent=15.0):
        clean_text = text.replace('**', '').replace('*', '').replace('`', '')
        lines = self.wrap_text(clean_text, self.printable_width - indent, 'F1', 10)
        
        line_height = 13.5
        self.check_space(line_height * len(lines))
        # Draw bullet
        self.draw_text(bullet_char, self.margin_left + 4, self.y, 'F2', 10, (0.1, 0.45, 0.8))
        
        for i, line in enumerate(lines):
            self.draw_text(line, self.margin_left + indent, self.y, 'F1', 10, (0.15, 0.15, 0.15))
            self.y -= line_height
            if i < len(lines) - 1:
                self.check_space(line_height)
        self.y -= 2

    def add_code_box(self, code_text):
        lines = code_text.split('\n')
        line_height = 11.0
        padding = 8.0
        
        # Split into blocks that fit on pages
        max_lines_per_block = int((self.height - self.margin_top - self.margin_bottom - 20) / line_height)
        
        i = 0
        while i < len(lines):
            remaining_on_page = int((self.y - self.margin_bottom - 20) / line_height)
            if remaining_on_page < 4:
                self.new_page('content')
                remaining_on_page = int((self.y - self.margin_bottom - 20) / line_height)
                
            chunk_lines = lines[i : i + remaining_on_page]
            chunk_h = len(chunk_lines) * line_height + padding * 2
            
            box_y = self.y - chunk_h
            self.draw_rect(self.margin_left, box_y, self.printable_width, chunk_h, fill=(0.96, 0.97, 0.98), stroke=(0.82, 0.85, 0.88))
            
            text_y = self.y - padding - 8.0
            for cline in chunk_lines:
                # Truncate if too long
                trunc = cline[:88]
                self.draw_text(trunc, self.margin_left + padding, text_y, 'F4', 8.5, (0.15, 0.2, 0.25))
                text_y -= line_height
                
            self.y = box_y - 8.0
            i += len(chunk_lines)

    def add_table(self, header_cols, rows):
        num_cols = len(header_cols)
        if num_cols == 0:
            return
            
        # Distribute column widths
        col_widths = []
        if num_cols == 2:
            col_widths = [self.printable_width * 0.35, self.printable_width * 0.65]
        elif num_cols == 3:
            col_widths = [self.printable_width * 0.15, self.printable_width * 0.35, self.printable_width * 0.50]
        elif num_cols == 4:
            col_widths = [self.printable_width * 0.10, self.printable_width * 0.30, self.printable_width * 0.30, self.printable_width * 0.30]
        elif num_cols == 6:
            col_widths = [self.printable_width * 0.08, self.printable_width * 0.22, self.printable_width * 0.24, self.printable_width * 0.24, self.printable_width * 0.12, self.printable_width * 0.10]
        else:
            w = self.printable_width / num_cols
            col_widths = [w] * num_cols

        row_line_h = 11.5
        padding = 4.0

        def render_header():
            h_max_lines = 1
            wrapped_h = []
            for idx, c in enumerate(header_cols):
                clean = c.replace('**', '').replace('*', '').strip()
                wlines = self.wrap_text(clean, col_widths[idx] - padding * 2, 'F2', 8.5)
                wrapped_h.append(wlines)
                h_max_lines = max(h_max_lines, len(wlines))
            
            hdr_h = h_max_lines * row_line_h + padding * 2
            self.check_space(hdr_h + 10)
            
            box_y = self.y - hdr_h
            self.draw_rect(self.margin_left, box_y, self.printable_width, hdr_h, fill=(0.15, 0.35, 0.65), stroke=(0.15, 0.35, 0.65))
            
            for idx, wlines in enumerate(wrapped_h):
                col_x = self.margin_left + sum(col_widths[:idx]) + padding
                for l_i, l_text in enumerate(wlines):
                    ty = self.y - padding - 8.0 - (l_i * row_line_h)
                    self.draw_text(l_text, col_x, ty, 'F2', 8.5, (1.0, 1.0, 1.0))
            self.y = box_y

        render_header()

        for r_idx, r in enumerate(rows):
            # calculate height needed for row
            wrapped_cells = []
            max_lines = 1
            for idx, c in enumerate(r):
                clean = c.replace('**', '').replace('*', '').strip()
                wlines = self.wrap_text(clean, col_widths[idx] - padding * 2, 'F1', 8.0)
                wrapped_cells.append(wlines)
                max_lines = max(max_lines, len(wlines))
            
            row_h = max_lines * row_line_h + padding * 2
            
            if self.y - row_h < self.margin_bottom + 15:
                self.new_page('content')
                render_header()
                
            box_y = self.y - row_h
            fill = (0.97, 0.98, 0.99) if r_idx % 2 == 1 else (1.0, 1.0, 1.0)
            self.draw_rect(self.margin_left, box_y, self.printable_width, row_h, fill=fill, stroke=(0.82, 0.85, 0.88), stroke_width=0.4)
            
            # draw cell dividers
            cx = self.margin_left
            for w in col_widths[:-1]:
                cx += w
                self.draw_line(cx, box_y, cx, box_y + row_h, 0.3, (0.85, 0.87, 0.9))
                
            for idx, wlines in enumerate(wrapped_cells):
                col_x = self.margin_left + sum(col_widths[:idx]) + padding
                for l_i, l_text in enumerate(wlines):
                    ty = self.y - padding - 7.5 - (l_i * row_line_h)
                    self.draw_text(l_text, col_x, ty, 'F1', 8.0, (0.1, 0.1, 0.1))
            self.y = box_y
        self.y -= 10

    # --- Cover Page Generator ---
    def render_cover_page(self):
        self.new_page('cover')
        
        # Outer decorative frame
        self.draw_rect(35, 35, self.width - 70, self.height - 70, stroke=(0.15, 0.35, 0.65), stroke_width=1.5)
        self.draw_rect(38, 38, self.width - 76, self.height - 76, stroke=(0.7, 0.75, 0.8), stroke_width=0.5)
        
        cy = self.height - 110
        
        # Title
        title_lines = [
            "RANCANG BANGUN APLIKASI MOBILE",
            "SISTEM INFORMASI PELAYANAN MEDIS SIRKUMSISI",
            "RUMAH SUNAT ELNARA (KLINIK EL MEDIKA)",
            "BERBASIS ANDROID DAN RESTFUL API",
            "TERINTEGRASI PAYMENT GATEWAY"
        ]
        for line in title_lines:
            w = self.get_text_width(line, 'F2', 13.5)
            x = (self.width - w) / 2.0
            self.draw_text(line, x, cy, 'F2', 13.5, (0.08, 0.2, 0.45))
            cy -= 20
            
        cy -= 20
        sub = "(Laporan Proyek Akhir Mata Kuliah Aplikasi Mobile)"
        w = self.get_text_width(sub, 'F2', 11)
        self.draw_text(sub, (self.width - w) / 2.0, cy, 'F2', 11, (0.2, 0.3, 0.4))
        
        cy -= 45
        w = self.get_text_width("Disusun Oleh:", 'F1', 11)
        self.draw_text("Disusun Oleh:", (self.width - w) / 2.0, cy, 'F1', 11, (0.3, 0.3, 0.3))
        
        cy -= 22
        authors = [
            ("Abdur Rouf Hanafi", "24781001"),
            ("Nadiya Ghefira El Firsi", "24781018"),
            ("Nayla Putri Syafira A", "24781019"),
            ("Sofi Ramadhani", "24781027"),
        ]
        for name, nim in authors:
            row_text = f"{name:<30} {nim}"
            w = self.get_text_width(row_text, 'F5', 10.5)
            self.draw_text(row_text, (self.width - w) / 2.0, cy, 'F5', 10.5, (0.1, 0.1, 0.1))
            cy -= 18
            
        # Institutional Badge Box
        cy -= 40
        badge_w, badge_h = 100, 100
        bx = (self.width - badge_w) / 2.0
        by = cy - badge_h
        self.draw_rect(bx, by, badge_w, badge_h, fill=(0.95, 0.97, 1.0), stroke=(0.15, 0.35, 0.65), stroke_width=1.0)
        self.draw_text("POLITEKNIK", bx + 16, by + 68, 'F2', 10, (0.1, 0.3, 0.6))
        self.draw_text("NEGERI", bx + 28, by + 52, 'F2', 10, (0.1, 0.3, 0.6))
        self.draw_text("LAMPUNG", bx + 21, by + 36, 'F2', 10, (0.8, 0.5, 0.1))
        self.draw_text("2026", bx + 36, by + 18, 'F1', 9, (0.3, 0.3, 0.3))
        
        # Footer Affiliation
        fy = 150
        inst_lines = [
            "POLITEKNIK NEGERI LAMPUNG",
            "JURUSAN TEKNOLOGI INFORMASI",
            "PROGRAM STUDI MANAJEMEN INFORMATIKA",
            "BANDAR LAMPUNG",
            "2026"
        ]
        for line in inst_lines:
            w = self.get_text_width(line, 'F2', 11)
            self.draw_text(line, (self.width - w) / 2.0, fy, 'F2', 11, (0.1, 0.15, 0.3))
            fy -= 16

    # --- Build Document & Page Numbers ---
    def generate_pdf(self):
        self.finish()
        total_pages = len(self.pages)
        
        # Calculate content page numbers
        content_page_num = 1
        prelim_page_num = 1
        
        roman_numerals = ["i", "ii", "iii", "iv", "v", "vi", "vii", "viii", "ix", "x"]
        
        for i in range(total_pages):
            ptype = self.page_types[i]
            if ptype == 'cover':
                continue
                
            # Header
            self.pages[i].append(
                f"BT /F3 8 Tf 0.45 0.5 0.55 rg {self.margin_left:.2f} {self.height - 40:.2f} Td (Rancang Bangun Aplikasi Mobile - Rumah Sunat Elnara \\(Klinik El Medika\\)) Tj ET"
            )
            self.pages[i].append(
                f"0.8 0.85 0.9 RG 0.5 w {self.margin_left:.2f} {self.height - 45:.2f} m {self.margin_left + self.printable_width:.2f} {self.height - 45:.2f} l S"
            )
            
            # Footer
            self.pages[i].append(
                f"0.8 0.85 0.9 RG 0.5 w {self.margin_left:.2f} 45 m {self.margin_left + self.printable_width:.2f} 45 l S"
            )
            self.pages[i].append(
                f"BT /F1 8 Tf 0.4 0.4 0.4 rg {self.margin_left:.2f} 32 Td (Program Studi Manajemen Informatika - Politeknik Negeri Lampung) Tj ET"
            )
            
            if ptype == 'prelim':
                p_label = roman_numerals[prelim_page_num - 1] if prelim_page_num <= len(roman_numerals) else str(prelim_page_num)
                w = self.get_text_width(p_label, 'F1', 8.5)
                px = self.margin_left + self.printable_width - w
                self.pages[i].append(f"BT /F1 8.5 Tf 0.2 0.2 0.2 rg {px:.2f} 32 Td ({p_label}) Tj ET")
                prelim_page_num += 1
            else:
                p_label = f"Halaman {content_page_num}"
                w = self.get_text_width(p_label, 'F1', 8.5)
                px = self.margin_left + self.printable_width - w
                self.pages[i].append(f"BT /F1 8.5 Tf 0.2 0.2 0.2 rg {px:.2f} 32 Td ({p_label}) Tj ET")
                content_page_num += 1

        # Assemble PDF Objects
        page_obj_start = 3
        content_obj_start = page_obj_start + total_pages
        font_f1 = content_obj_start + total_pages
        font_f2 = font_f1 + 1
        font_f3 = font_f2 + 1
        font_f4 = font_f3 + 1
        font_f5 = font_f4 + 1
        total_objects = font_f5

        kids_refs = ' '.join([f"{page_obj_start + i} 0 R" for i in range(total_pages)])
        objects = {}

        objects[1] = b"<< /Type /Catalog /Pages 2 0 R >>"
        objects[2] = f"<< /Type /Pages /Kids [{kids_refs}] /Count {total_pages} >>".encode('latin1')

        fonts_dict = f"<< /F1 {font_f1} 0 R /F2 {font_f2} 0 R /F3 {font_f3} 0 R /F4 {font_f4} 0 R /F5 {font_f5} 0 R >>"

        for i in range(total_pages):
            page_id = page_obj_start + i
            content_id = content_obj_start + i
            objects[page_id] = f"<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {self.width} {self.height}] /Contents {content_id} 0 R /Resources << /Font {fonts_dict} >> >>".encode('latin1')

            stream_str = "\n".join(self.pages[i])
            c_bytes = stream_str.encode('latin1', 'replace')
            compressed = zlib.compress(c_bytes)
            objects[content_id] = f"<< /Length {len(compressed)} /Filter /FlateDecode >>\nstream\n".encode('latin1') + compressed + b"\nendstream"

        objects[font_f1] = b"<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>"
        objects[font_f2] = b"<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>"
        objects[font_f3] = b"<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>"
        objects[font_f4] = b"<< /Type /Font /Subtype /Type1 /BaseFont /Courier /Encoding /WinAnsiEncoding >>"
        objects[font_f5] = b"<< /Type /Font /Subtype /Type1 /BaseFont /Courier-Bold /Encoding /WinAnsiEncoding >>"

        out = [b"%PDF-1.4\n"]
        offsets = {}
        curr_offset = len(out[0])

        for obj_id in range(1, total_objects + 1):
            offsets[obj_id] = curr_offset
            header = f"{obj_id} 0 obj\n".encode('latin1')
            body = objects[obj_id]
            footer = b"\nendobj\n"
            chunk = header + body + footer
            out.append(chunk)
            curr_offset += len(chunk)

        xref_offset = curr_offset
        xref_lines = [f"xref\n0 {total_objects + 1}\n0000000000 65535 f \n"]
        for obj_id in range(1, total_objects + 1):
            xref_lines.append(f"{offsets[obj_id]:010d} 00000 n \n")

        trailer = f"trailer\n<< /Size {total_objects + 1} /Root 1 0 R >>\nstartxref\n{xref_offset}\n%%EOF\n"
        out.append("".join(xref_lines).encode('latin1'))
        out.append(trailer.encode('latin1'))

        with open(self.filename, 'wb') as f:
            f.write(b"".join(out))
        print(f"PDF successfully generated: {self.filename} ({total_pages} pages, {len(b''.join(out))} bytes)")


def parse_and_convert_markdown(md_path, pdf_path):
    with open(md_path, 'r', encoding='utf-8') as f:
        content = f.read()

    pdf = ReportPDFGenerator(pdf_path)
    pdf.render_cover_page()

    lines = content.split('\n')
    i = 0
    in_cover_header = True
    in_code_block = False
    code_block_lines = []
    
    table_headers = []
    table_rows = []
    in_table = False

    while i < len(lines):
        line = lines[i].rstrip()
        
        # Skip the original markdown cover until Kata Pengantar
        if in_cover_header:
            if line.startswith('## KATA PENGANTAR'):
                in_cover_header = False
                pdf.new_page('prelim')
                pdf.add_heading('KATA PENGANTAR', 1)
                i += 1
                continue
            i += 1
            continue

        # Handle code blocks
        if line.startswith('```'):
            if in_code_block:
                in_code_block = False
                pdf.add_code_box('\n'.join(code_block_lines))
                code_block_lines = []
            else:
                in_code_block = True
                code_block_lines = []
            i += 1
            continue

        if in_code_block:
            code_block_lines.append(line)
            i += 1
            continue

        # Handle tables
        if line.strip().startswith('|') and '|' in line.strip()[1:]:
            parts = [c.strip() for c in line.strip().split('|')[1:-1]]
            if not in_table:
                # header row
                table_headers = parts
                in_table = True
                i += 1
                # next line might be separator
                if i < len(lines) and '---' in lines[i]:
                    i += 1
                continue
            else:
                table_rows.append(parts)
                i += 1
                continue
        else:
            if in_table:
                pdf.add_table(table_headers, table_rows)
                in_table = False
                table_headers = []
                table_rows = []

        # Empty line
        if not line.strip() or line.strip() == '<br>' or line.strip() == '---':
            i += 1
            continue

        # Headings
        if line.startswith('## DAFTAR ISI'):
            pdf.new_page('prelim')
            pdf.add_heading('DAFTAR ISI', 1)
            i += 1
            continue
        elif line.startswith('## BAB I: '):
            pdf.add_heading("BAB I\nPENDAHULUAN", 1)
            i += 1
            continue
        elif line.startswith('## BAB II: '):
            pdf.add_heading("BAB II\nTINJAUAN PUSTAKA", 1)
            i += 1
            continue
        elif line.startswith('## BAB III: '):
            pdf.add_heading("BAB III\nMETODOLOGI DAN PERANCANGAN SISTEM", 1)
            i += 1
            continue
        elif line.startswith('## BAB IV: '):
            pdf.add_heading("BAB IV\nHASIL DAN PEMBAHASAN", 1)
            i += 1
            continue
        elif line.startswith('## BAB V: '):
            pdf.add_heading("BAB V\nKESIMPULAN DAN SARAN", 1)
            i += 1
            continue
        elif line.startswith('## DAFTAR PUSTAKA'):
            pdf.add_heading("DAFTAR PUSTAKA", 1)
            i += 1
            continue
        elif line.startswith('### '):
            pdf.add_heading(line[4:], 2)
            i += 1
            continue
        elif line.startswith('#### '):
            pdf.add_heading(line[5:], 3)
            i += 1
            continue

        # List items & Daftar Isi links
        link_match = re.match(r'^(\s*)[-*]\s+\[(.*?)\]\(.*?\)', line)
        if link_match:
            indent_spaces = len(link_match.group(1))
            title_text = link_match.group(2)
            indent_pt = 16.0 + (indent_spaces * 8.0)
            bullet = '-' if indent_spaces > 0 else '•'
            pdf.add_bullet(title_text, bullet_char=bullet, indent=indent_pt)
            i += 1
            continue

        if line.strip().startswith('- '):
            pdf.add_bullet(line.strip()[2:], bullet_char='•')
            i += 1
            continue
        elif re.match(r'^\d+\.\s', line.strip()):
            m = re.match(r'^(\d+\.)\s(.*)', line.strip())
            pdf.add_bullet(m.group(2), bullet_char=m.group(1), indent=20.0)
            i += 1
            continue
        elif re.match(r'^[a-z]\.\s', line.strip()):
            m = re.match(r'^([a-z]\.)\s(.*)', line.strip())
            pdf.add_bullet(m.group(2), bullet_char=m.group(1), indent=24.0)
            i += 1
            continue

        # Standard paragraph
        pdf.add_paragraph(line)
        i += 1

    if in_table:
        pdf.add_table(table_headers, table_rows)

    pdf.generate_pdf()

if __name__ == '__main__':
    md_file = os.path.abspath('LAPORAN_PROYEK_APLIKASI_MOBILE_ELNARA.md')
    pdf_file = os.path.abspath('LAPORAN_PROYEK_APLIKASI_MOBILE_ELNARA.pdf')
    parse_and_convert_markdown(md_file, pdf_file)
