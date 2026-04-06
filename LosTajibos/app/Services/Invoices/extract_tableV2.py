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
    
    columnas_esperadas = {
        "codigo": ["CÓDIGO PRODUCTO", "CÓDIGO PRODUCTO/SERVICIO", "COD", "CÓDIGO\nPRODUCTO", "CÓDIGO\nPRODUCTO /\nSERVICIO","CÓDIGO \nPRODUCTO /\nSERVICIO"],
        "cantidad": ["CANTIDAD", "CANT."],
        "um": ["UNIDAD DE MEDIDA","UNIDAD DE\nMEDIDA", "U. MEDIDA", "UM"],
        "descripcion": ["DESCRIPCIÓN", "DESC"],
        "precio_unitario": ["PRECIO UNITARIO","PRECIO\nUNITARIO", "P. UNITARIO", "PRECIO"],
        "descuento": ["DESCUENTO", "DESC."],
        "sub_total": ["SUBTOTAL", "TOTAL PARCIAL", "SUB-TOTAL"]
    }

    header_indices = None  # Para almacenar los índices de las cabeceras cuando se encuentren

    for page in pdf.pages:
        tables = page.extract_tables()
        if not tables:
            continue

        for table in tables:  # Recorrer todas las tablas en la página
            if not table or len(table) < 2:
                continue  # Ignorar tablas vacías o con una sola fila (posiblemente una cabecera sola)

            cabeceras = table[0]  # Primera fila como encabezados
            if header_indices is None:  # Solo definir las cabeceras la primera vez que se encuentren
                header_indices = {}
                for col_std, posibles_nombres in columnas_esperadas.items():
                    for i, cabecera in enumerate(cabeceras):
                        if cabecera in posibles_nombres:
                            header_indices[col_std] = i
                            break
            
            # Si no se encontraron cabeceras válidas, se ignora la tabla
            if not header_indices:
                continue

            for row in table[1:]:  # Omitir la fila de cabeceras
                extracted_row = {col: row[idx] if idx < len(row) else "" for col, idx in header_indices.items()}
                
                # Filtrar filas vacías o incorrectas
                if any(extracted_row.values()):  
                    all_pages_data.append(extracted_row)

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

    # pdf_path = "C:\\WebProjects\\LosTajibos\\storage\\app\\protected\\PDF\\Siat\\factura 3127043014 11617 D5F601D5F555CE9B4B38129913C97D0B4112DAA2A1800D932C3091F74.pdf"
    output_json = main(pdf_path)
    # print(output_json)  # Esto imprime el JSON en la salida estándar
    print(json.dumps(output_json, indent=4, ensure_ascii=False))
