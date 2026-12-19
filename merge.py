import html
import re
import xml.etree.ElementTree as ET

SVG_IN = r"C:\Users\USER\PhpstormProjects\CSE470\Class Diagram R1-R15.drawio.svg"
SVG_OUT = r"C:\Users\USER\PhpstormProjects\CSE470\Class Diagram R1-R20.drawio.svg"

with open(SVG_IN, "r", encoding="utf-8") as f:
    svg_text = f.read()

m = re.search(r'content="([^"]+)"', svg_text)
if not m:
    raise SystemExit("content attribute not found")
decoded_xml = html.unescape(m.group(1))

root = ET.fromstring(decoded_xml)
root_elem = root.find(".//mxGraphModel/root")

cells_before = len(list(root_elem))
print(f"mxCell count before: {cells_before}")

def find_cell_by_value(parent, value):
    for c in parent.findall("mxCell"):
        v = c.get("value", "")
        if value in v:
            return c
    return None

inv_cell = find_cell_by_value(root_elem, "Inventory")
don_cell = find_cell_by_value(root_elem, "Donation")
if inv_cell is None or don_cell is None:
    raise SystemExit("Inventory or Donation cell not found")
inv_id = inv_cell.get("id")
don_id = don_cell.get("id")
print(f"Inventory id: {inv_id}")
print(f"Donation id:  {don_id}")

max_y = 0.0
for c in root_elem.iter("mxCell"):
    geo = c.find("mxGeometry")
    if geo is not None:
        y = float(geo.get("y", 0) or 0)
        h = float(geo.get("height", 0) or 0)
        max_y = max(max_y, y + h)
print(f"max_y: {max_y}")

start_y = 4600
col_w, row_h, cell_w, cell_h, start_x = 340, 300, 310, 260, 2800

classes = [
    ("Disaster", "entity", ["+id: String", "+name: String", "+type: String", "+severity: String", "+status: String", "+zoneID: String", "+createdAt: Date"]),
    ("Zone", "entity", ["+id: String", "+name: String", "+type: String", "+capacity: int"]),
    ("VolunteerProfile", "entity", ["+id: String", "+name: String", "+skills: String[]", "+availability: String", "+status: String"]),
    ("DutyAssignment", "entity", ["+id: String", "+disasterID: String", "+zoneID: String", "+volunteerID: String", "+shiftStart: Date", "+shiftEnd: Date", "+status: String"]),
    ("ReliefRequest", "entity", ["+id: String", "+disasterID: String", "+zoneID: String", "+type: String", "+quantity: int", "+priority: String", "+status: String"]),
    ("AuditTrail", "entity", ["+id: String", "+entityType: String", "+entityID: String", "+action: String", "+userID: String", "+timestamp: Date"]),
    ("DisasterController", "controller", ["+createDisaster()", "+updateDisaster()", "+closeDisaster()"]),
    ("VolunteerController", "controller", ["+registerVolunteer()", "+assignDuty()", "+updateAvailability()"]),
    ("AssessmentController", "controller", ["+assessImpact()", "+requestRelief()", "+updatePriority()"]),
    ("EscalationController", "controller", ["+escalateRequest()", "+checkEscalations()"]),
    ("AuditController", "controller", ["+logAction()", "+getAuditTrail()"]),
    ("CheckEscalations", "command", ["+execute()"]),
]

style_map = {
    "entity":     "fillColor=#EDFFF0;strokeColor=#82b366;",
    "controller": "fillColor=#FFF2CC;strokeColor=#D79B00;",
    "command":    "fillColor=#D5E8D4;strokeColor=#82B366;",
}

new_ids = {}
for i, (name, kind, attrs) in enumerate(classes):
    col, row = i % 3, i // 3
    x = start_x + col * col_w
    y = start_y + row * row_h
    cid = f"r16-{name}"
    new_ids[name] = cid

    container = ET.SubElement(root_elem, "mxCell", {
        "id": cid, "parent": "1",
        "style": "shape=ext;double=1;rounded=0;whiteSpace=wrap;html=1;" + style_map[kind],
        "value": "", "vertex": "1",
    })
    ET.SubElement(container, "mxGeometry", {
        "height": str(cell_h), "width": str(cell_w), "x": str(int(x)), "y": str(int(y)), "as": "geometry",
    })

    tc = ET.SubElement(root_elem, "mxCell", {
        "id": f"{cid}-title", "parent": cid,
        "style": "text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;",
        "value": f"<b>{name}</b>", "vertex": "1",
    })
    ET.SubElement(tc, "mxGeometry", {"x": "0", "y": "0", "width": str(cell_w), "height": "30", "as": "geometry"})

    ac = ET.SubElement(root_elem, "mxCell", {
        "id": f"{cid}-attrs", "parent": cid,
        "style": "text;html=1;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=10;",
        "value": "<br>".join(attrs), "vertex": "1",
    })
    ET.SubElement(ac, "mxGeometry", {"x": "0", "y": "30", "width": str(cell_w), "height": str(cell_h - 30), "as": "geometry"})

internal_edges = [
    ("Disaster", "Zone", "contains"),
    ("Disaster", "ReliefRequest", "has"),
    ("Disaster", "DutyAssignment", "assigns"),
    ("Zone", "ReliefRequest", "requests"),
    ("Zone", "DutyAssignment", "hosts"),
    ("VolunteerProfile", "DutyAssignment", "assignedTo"),
    ("DutyAssignment", "VolunteerProfile", "for"),
    ("DutyAssignment", "Disaster", "belongsTo"),
    ("DutyAssignment", "Zone", "at"),
    ("ReliefRequest", "Disaster", "for"),
    ("ReliefRequest", "Zone", "at"),
    ("CheckEscalations", "ReliefRequest", "escalates"),
    ("AuditTrail", "Disaster", "audits"),
    ("AuditTrail", "DutyAssignment", "audits"),
    ("AuditTrail", "ReliefRequest", "audits"),
    ("DisasterController", "Disaster", "manages"),
    ("VolunteerController", "VolunteerProfile", "manages"),
    ("AssessmentController", "ReliefRequest", "manages"),
    ("EscalationController", "ReliefRequest", "escalates"),
    ("AuditController", "AuditTrail", "manages"),
]

edge_count = 0
for src, tgt, label in internal_edges:
    eid = f"r16-edge-{edge_count}"
    ec = ET.SubElement(root_elem, "mxCell", {
        "id": eid, "parent": "1",
        "style": "edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;",
        "value": label, "edge": "1",
        "source": new_ids[src], "target": new_ids[tgt],
    })
    ET.SubElement(ec, "mxGeometry", {"relative": "1", "as": "geometry"})
    edge_count += 1

external_edges = [
    ("Disaster", inv_id, "consumes"),
    ("Zone", inv_id, "stores"),
    ("AssessmentController", inv_id, "checks"),
    ("AuditController", don_id, "audits"),
]
for src, tgt_id, label in external_edges:
    eid = f"r16-ext-{edge_count}"
    ec = ET.SubElement(root_elem, "mxCell", {
        "id": eid, "parent": "1",
        "style": "edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;",
        "value": label, "edge": "1",
        "source": new_ids[src], "target": tgt_id,
    })
    ET.SubElement(ec, "mxGeometry", {"relative": "1", "as": "geometry"})
    edge_count += 1

cells_after = len(list(root_elem))
print(f"mxCell count after:  {cells_after}")
print(f"Added {cells_after - cells_before} cells ({len(classes)} classes x3 + {edge_count} edges)")

ET.indent(root, space="  ")
new_xml = ET.tostring(root, encoding="unicode")
new_encoded = html.escape(new_xml, quote=True).replace("\n", "&#10;").replace("\r", "&#13;")

new_svg = svg_text[:m.start(1)] + new_encoded + svg_text[m.end(1):]

with open(SVG_OUT, "w", encoding="utf-8") as f:
    f.write(new_svg)
print(f"Saved to {SVG_OUT}")