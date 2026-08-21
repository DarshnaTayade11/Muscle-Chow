<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Creation</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        input, button, select { width: 100%; padding: 10px; margin-top: 10px; border: 1px solid #ccc; border-radius: 4px; }
        table { width: 100%; margin-top: 10px; border-collapse: collapse; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: center; }
        .actions { display: flex; justify-content: space-between; margin-top: 10px; }
        .actions button { width: 32%; }
        .template-preview { margin-top: 10px; text-align: center; }
        .template-preview img { width: 100%; max-height: 200px; object-fit: contain; border: 1px solid #ccc; }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>



</head>
<body>
    <div class="container">
        <h2>Create Invoice</h2>
        <label for="template">Choose Template:</label>
        <select id="template" onchange="updateTemplatePreview()">
            <option value="classic">Classic</option>
            <option value="modern">Modern</option>
            <option value="minimal">Minimal</option>
        </select>
        <div class="template-preview">
            <img id="template-img" src="classic-template.jpg" alt="Invoice Template Preview">
        </div>
        <input type="text" placeholder="Client Name">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="invoice-items">
                <tr>
                    <td><input type="text" placeholder="Item Name"></td>
                    <td><input type="number" placeholder="Quantity" value="1"></td>
                    <td><input type="number" placeholder="Price" value="0"></td>
                    <td>0.00</td>
                </tr>
            </tbody>
        </table>
        <button onclick="addItem()">Add Item</button>
        <input type="number" placeholder="Tax %">
        <input type="number" placeholder="Discount">
        <h3>Total: 0.00</h3>
        <div class="actions">
            <button>Save</button>
            <button>Send Invoice</button>
           <button onclick="downloadInvoice()">Download PDF</button>

        </div>
    </div>

    <script>
        function addItem() {
            const table = document.getElementById("invoice-items");
            const row = document.createElement("tr");
            row.innerHTML = `
                <td><input type="text" placeholder="Item Name"></td>
                <td><input type="number" placeholder="Quantity" value="1"></td>
                <td><input type="number" placeholder="Price" value="0"></td>
                <td>$0.00</td>
            `;
            table.appendChild(row);
        }

        function updateTemplatePreview() {
            const template = document.getElementById("template").value;
            const img = document.getElementById("template-img");
            if (template === "classic") {
                img.src = "classic-template.jpg";
            } else if (template === "modern") {
                img.src = "modern-template.jpg";
            } else {
                img.src = "minimal-template.jpg";
            }
        }
    </script>
   <script>
    function downloadInvoice() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Invoice Title
        doc.setFontSize(18);
        doc.text("Invoice", 85, 20);
        
        // Client Name
        let clientName = document.querySelector("input[type='text']").value || "N/A";
        doc.setFontSize(12);
        doc.text("Client Name: " + clientName, 20, 30);

        // Table Data Collection
        let tableData = [];
        let rows = document.querySelectorAll("#invoice-items tr");

        rows.forEach(row => {
            let cols = row.querySelectorAll("input");
            if (cols.length > 0) {
                let item = cols[0].value || "N/A";
                let qty = cols[1].value || "0";
                let price = cols[2].value || "0.00";
                let total = (qty * price).toFixed(2);

                tableData.push([item, qty, `${price}`, `${total}`, "OK"]);
            }
        });

        // Generate Table in PDF
        doc.autoTable({
            head: [["Item", "Quantity", "Price", "Total", "Status"]],
            body: tableData,
            startY: 40
        });

        // Calculate Total (Replace with actual logic)
        let totalAmount = tableData.reduce((sum, row) => sum + parseFloat(row[3].replace('$', '')), 0);
        doc.text(`Total: ${totalAmount.toFixed(2)}`, 20, doc.lastAutoTable.finalY + 10);

        // Save the PDF
        doc.save("invoice.pdf");
    }
</script>


</body>
</html>
