$xlsx='C:\Users\macah\Desktop\Products2.xlsx'
$out='pos\install\import_products2_replace.sql'

function Esc([string]$s){
  if($null -eq $s){ return '' }
  return $s.Replace('\\','\\\\').Replace("'","''").Trim()
}
function ToDec($v){
  $s=[string]$v
  if([string]::IsNullOrWhiteSpace($s)){ return '0.00' }
  $n=0.0
  if([double]::TryParse($s,[ref]$n)){ return ('{0:0.00}' -f $n) }
  return '0.00'
}
function ToQty($v){
  $s=[string]$v
  if([string]::IsNullOrWhiteSpace($s)){ return '0.00' }
  $n=0.0
  if([double]::TryParse($s,[ref]$n)){ return ('{0:0.00}' -f $n) }
  return '0.00'
}
function ToSqlDate([string]$t){
  $t=$t.Trim()
  if($t -eq ''){ return 'NULL' }
  try {
    $dt=[datetime]::Parse($t)
    return "'" + $dt.ToString('yyyy-MM-dd') + "'"
  } catch {
    return 'NULL'
  }
}
function IsMed([string]$name){
  $n=$name.ToLower()
  $groceryKeywords = 'juice|soda|softdrink|cola|water|coffee|tea|milk|sardines|corned beef|tuna|noodles|spaghetti|sauce|ketchup|mayonnaise|biscuits|bread|eggs|rice|sugar|oil|vinegar|soy sauce|fish sauce|detergent|conditioner|dishwashing|soap|shampoo|toothpaste|ice cream|chocolate|candy|snack|chips'
  if($n -match $groceryKeywords){ return $false }

  $medKeywords = 'paracetamol|amoxicillin|cetirizine|loperamide|omeprazole|losartan|amlodipine|atorvastatin|metformin|co-amoxiclav|ascorbic|vitamin|antibiotic|analgesic|antihistamine|antacid|anti-inflammatory|bp|hypertension|diabetes|capsule|caplet|tablet|\btab\b|syrup|drops|ointment|cream|suspension|injection'
  if($n -match $medKeywords){ return $true }

  if($n -match '\b\d+\s*mg\b'){ return $true }
  return $false
}
function BuildSku([string]$productNumber, [bool]$isMedicine){
  if($isMedicine){
    return 'PHARM-' + $productNumber
  }
  return 'GROC-' + $productNumber
}

$excel=New-Object -ComObject Excel.Application
$excel.Visible=$false
$excel.DisplayAlerts=$false
$wb=$excel.Workbooks.Open($xlsx)
$ws=$wb.Worksheets.Item('Products')
$used=$ws.UsedRange
$rows=$used.Rows.Count
$products=@{}
$batches=@{}
for($r=2;$r -le $rows;$r++){
  $pn=Esc([string]$ws.Cells.Item($r,3).Text)
  if($pn -eq ''){ continue }
  $batch=Esc([string]$ws.Cells.Item($r,2).Text)
  if($batch -eq ''){ $batch='1' }
  $pname=Esc([string]$ws.Cells.Item($r,4).Text)
  $dprice=ToDec([string]$ws.Cells.Item($r,5).Text)
  $price=ToDec([string]$ws.Cells.Item($r,7).Text)
  $stocks=ToQty([string]$ws.Cells.Item($r,8).Text)
  $exp=ToSqlDate([string]$ws.Cells.Item($r,9).Text)

  if(-not $products.ContainsKey($pn)){
    $products[$pn]=[ordered]@{
      pn=$pn
      pname=$pname
      cost=$dprice
      sell=$price
      med=(IsMed $pname)
    }
  } else {
    if($pname -ne ''){ $products[$pn].pname=$pname }
    if([double]$dprice -gt 0){ $products[$pn].cost=$dprice }
    if([double]$price -gt 0){ $products[$pn].sell=$price }
  }

  $k=$pn + '|' + $batch
  if(-not $batches.ContainsKey($k)){
    $batches[$k]=[ordered]@{
      pn=$pn
      batch=$batch
      qty=[double]$stocks
      exp=$exp
    }
  } else {
    $batches[$k].qty += [double]$stocks
    if($batches[$k].exp -eq 'NULL' -and $exp -ne 'NULL'){ $batches[$k].exp=$exp }
  }
}

$wb.Close($false)
$excel.Quit()
[System.Runtime.Interopservices.Marshal]::ReleaseComObject($wb) | Out-Null
[System.Runtime.Interopservices.Marshal]::ReleaseComObject($excel) | Out-Null
[GC]::Collect()
[GC]::WaitForPendingFinalizers()

$lines=New-Object System.Collections.Generic.List[string]
$lines.Add('-- Auto-generated from Products2.xlsx')
$lines.Add('USE pos_pharmacy_grocery;')
$lines.Add('SET NAMES utf8mb4;')
$lines.Add('SET FOREIGN_KEY_CHECKS=0;')
$lines.Add('TRUNCATE TABLE stock_movements;')
$lines.Add('TRUNCATE TABLE sale_items;')
$lines.Add('TRUNCATE TABLE inventory_batches;')
$lines.Add('TRUNCATE TABLE returns;')
$lines.Add('TRUNCATE TABLE products;')
$lines.Add('SET FOREIGN_KEY_CHECKS=1;')
$lines.Add("INSERT IGNORE INTO categories(category_name) VALUES ('Pharmacy'),('Grocery');")
$lines.Add("INSERT IGNORE INTO units(unit_name) VALUES ('pcs');")
$lines.Add("SET @cat_pharmacy := (SELECT id FROM categories WHERE LOWER(category_name)='pharmacy' ORDER BY id LIMIT 1);")
$lines.Add("SET @cat_grocery := (SELECT id FROM categories WHERE LOWER(category_name)='grocery' ORDER BY id LIMIT 1);")
$lines.Add("SET @unit_pcs := (SELECT id FROM units ORDER BY CASE WHEN LOWER(unit_name)='pcs' THEN 0 ELSE 1 END, id LIMIT 1);")

foreach($p in ($products.GetEnumerator() | Sort-Object Name)){
  $sku=BuildSku $p.Value.pn ([bool]$p.Value.med)
  $barcode=$p.Value.pn
  if($p.Value.med){
    $catVar='@cat_pharmacy'; $isMed='1'; $requires='1'; $track='1'
  } else {
    $catVar='@cat_grocery'; $isMed='0'; $requires='0'; $track='0'
  }
  $lines.Add("INSERT INTO products (sku,barcode,product_name,category_id,unit_id,cost_price,sell_price,vat_rate,is_medicine,is_rx,is_regulated,requires_batch,track_expiry,min_stock,reorder_level,is_active) VALUES ('" + (Esc $sku) + "','" + (Esc $barcode) + "','" + (Esc $p.Value.pname) + "'," + $catVar + ",@unit_pcs," + $p.Value.cost + "," + $p.Value.sell + ",0.00," + $isMed + ",0,0," + $requires + "," + $track + ",0.00,0.00,1);")
}

foreach($b in ($batches.GetEnumerator() | Sort-Object Name)){
  $isMedicine = [bool]$products[$b.Value.pn].med
  $sku=BuildSku $b.Value.pn $isMedicine
  $batchNo='B' + $b.Value.batch
  $qty=('{0:0.00}' -f [double]$b.Value.qty)
  $lines.Add("INSERT INTO inventory_batches (product_id,supplier_id,batch_no,expiry_date,purchase_date,qty_received,qty_on_hand,unit_cost,selling_price_override) SELECT p.id,NULL,'" + (Esc $batchNo) + "'," + $b.Value.exp + ",CURDATE()," + $qty + "," + $qty + ",p.cost_price,NULL FROM products p WHERE p.sku='" + (Esc $sku) + "';")
}

$lines.Add('SELECT COUNT(*) AS imported_products FROM products;')
$lines.Add('SELECT COUNT(*) AS imported_batches FROM inventory_batches;')
Set-Content -Path $out -Value $lines -Encoding UTF8
Write-Output ('SQL_FILE=' + (Resolve-Path $out))
Write-Output ('UNIQUE_PRODUCTS=' + $products.Count)
Write-Output ('UNIQUE_BATCHES=' + $batches.Count)
