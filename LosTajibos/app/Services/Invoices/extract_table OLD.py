import pdfplumber
import pandas as pd
import json
import re
import sys

# Establecer la codificación a UTF-8
sys.stdout = open(sys.stdout.fileno(), mode='w', encoding='utf-8')

def extract_invoice_details(first_page_text):
    invoice_details = {}

    invoice_match = re.search(r'FACTURA N°\s*(\d+)', first_page_text)
    invoice_details['invoice_number'] = invoice_match.group(1) if invoice_match else ""

    cuf_match = re.search(r'CÓD\. AUTORIZACIÓN', first_page_text)
    if cuf_match:
        cuf_start_index = first_page_text.find('CÓD. AUTORIZACIÓN') + len('CÓD. AUTORIZACIÓN')
        cuf_block = first_page_text[cuf_start_index:].splitlines()

        cuf_lines = []
        for line in cuf_block[:4]:
            clean_line = re.sub(r'(No\. Punto de Venta 21|CASA MATRIZ)', '', line)
            clean_line = re.sub(r'[^A-F0-9]', '', clean_line.strip())
            if clean_line:
                cuf_lines.append(clean_line)

        invoice_details['customer_cuf'] = ''.join(cuf_lines)
    else:
        invoice_details['customer_cuf'] = ""

    date_match = re.search(r'Fecha:\s*(\d{2}/\d{2}/\d{4}\s*\d{2}:\d{2}\s*[AP]M)', first_page_text)
    invoice_details['invoice_date'] = date_match.group(1) if date_match else ""

    nit_match = re.search(r'NIT/CI/CEX:\s*(\d+)', first_page_text)
    invoice_details['customer_nit'] = nit_match.group(1) if nit_match else ""

    name_match = re.search(r'Nombre/Razón Social:\s*([^\n]+Cod\. Cliente:)', first_page_text)
    if name_match:
        customer_name = name_match.group(1).replace('Cod. Cliente:', '').strip()
    else:
        name_match = re.search(r'Nombre/Razón Social:\s*([^\n]+)', first_page_text)
        customer_name = name_match.group(1).strip() if name_match else ""
    invoice_details['customer_name'] = customer_name

    customer_code_match = re.search(r'Cod\. Cliente:\s*([^\n]+)', first_page_text)
    invoice_details['customer_code'] = customer_code_match.group(1).strip() if customer_code_match else ""

    subtotal_match = re.search(r'SUBTOTAL\s*Bs\s*([\d.]+)', first_page_text)
    invoice_details['subtotal'] = subtotal_match.group(1) if subtotal_match else ""

    discount_match = re.search(r'DESCUENTO\s*Bs\s*([\d.]+)', first_page_text)
    invoice_details['discount'] = discount_match.group(1) if discount_match else ""

    total_match = re.search(r'TOTAL\s*Bs\s*([\d.]+)', first_page_text)
    invoice_details['total'] = total_match.group(1) if total_match else ""

    words_match = re.search(r'Son:\s*([^\n]+)(?:\s*MONTO\s*GIFT)?', first_page_text)
    invoice_details['total_in_words'] = words_match.group(1).strip() if words_match else ""

    return invoice_details

def extract_line_items(pdf): 
    all_pages_data = []

    # Mapeo de las cabeceras esperadas exactamente como las has escrito
    columnas_esperadas = {
        "codigo": ["CÓDIGO PRODUCTO", "CÓDIGO PRODUCTO/SERVICIO", "COD", "CÓDIGO\nPRODUCTO", "CÓDIGO\nPRODUCTO /\nSERVICIO","CÓDIGO \nPRODUCTO /\nSERVICIO"],
        "cantidad": ["CANTIDAD", "CANT."],
        "um": ["UNIDAD DE MEDIDA","UNIDAD DE\nMEDIDA", "U. MEDIDA", "UM"],
        "descripcion": ["DESCRIPCIÓN", "DESC"],
        "precio_unitario": ["PRECIO UNITARIO","PRECIO\nUNITARIO", "P. UNITARIO", "PRECIO"],
        "descuento": ["DESCUENTO", "DESC."],
        "sub_total": ["SUBTOTAL", "TOTAL PARCIAL", "SUB-TOTAL"]
    }

    for page in pdf.pages:
        tables = page.extract_tables()
        if not tables:
            continue
        
        first_table = tables[0]  # Tomar la primera tabla encontrada

        # Identificar cabeceras y su posición
        cabeceras = first_table[0]  # Primera fila como encabezados
        column_indices = {}  # Mapeo de nombre estándar -> índice en la tabla
        
        for col_std, posibles_nombres in columnas_esperadas.items():
            for i, cabecera in enumerate(cabeceras):
                # Comparar las cabeceras tal como las has escrito en columnas_esperadas
                if cabecera in posibles_nombres:
                    column_indices[col_std] = i
                    break  # Salir cuando se encuentra el primer match
        
        # Si alguna columna esperada no se encuentra, se ignora en el mapeo
        extracted_data = []
        for row in first_table[1:]:  # Omitir la fila de cabeceras
            extracted_row = {col: row[idx] if idx < len(row) else "" for col, idx in column_indices.items()}
            extracted_data.append(extracted_row)

        all_pages_data.extend(extracted_data)

    return all_pages_data



def extract_invoice_data(pdf_path):
    with pdfplumber.open(pdf_path) as pdf:
        first_page_text = pdf.pages[0].extract_text()
        invoice_details = extract_invoice_details(first_page_text)
        line_items = extract_line_items(pdf)

    return {
        'invoice_details': invoice_details,
        'line_items': line_items
    }


def save_to_json(data, file_name):
    with open(file_name, 'w', encoding='utf-8') as f:
        json.dump(data, f, indent=2, ensure_ascii=False)


def main(pdf_path): 
    try:
        invoice_data = extract_invoice_data(pdf_path)

        return invoice_data

    except Exception as e:
        return json.dumps({"error": str(e)})


if __name__ == '__main__':
    if len(sys.argv) < 2:
        sys.exit(1)
    
    pdf_path = sys.argv[1]
    
    # Llamar a la función main y capturar el resultado JSON

    # pdf_path = "C:\\projects\\php\\LosTajibos\\storage\\app\\protected\\PDF\\Siat\\factura 1007039026 235930 44E7872BC5A79C839FA6121D45CE39068B08419E4963DC795B3871F74.pdf"
    output_json = main(pdf_path)
    # print(output_json)  # Esto imprime el JSON en la salida estándar
    print(json.dumps(output_json, indent=4, ensure_ascii=False))
