import zipfile
import os

root = r"c:\xampp\htdocs\andorid-print-sdk"
orig = os.path.join(root, "jp.co.canon.android.printservice.plugin_2.13.2.apk")
ppd_dir = os.path.join(root, "decoded", "assets", "driver", "ppd")
out = os.path.join(root, "build", "orig-patched.apk")
os.makedirs(os.path.dirname(out), exist_ok=True)

replacements = {}
for name in os.listdir(ppd_dir):
    if name.lower().endswith(".ppd"):
        replacements[f"assets/driver/ppd/{name}"] = os.path.join(ppd_dir, name)

print(f"Replacing {len(replacements)} PPD files")

with zipfile.ZipFile(orig, "r") as zin, zipfile.ZipFile(out, "w") as zout:
    skipped_meta = 0
    replaced = 0
    for info in zin.infolist():
        if info.filename.startswith("META-INF/"):
            skipped_meta += 1
            continue
        data = zin.read(info.filename)
        if info.filename in replacements:
            with open(replacements[info.filename], "rb") as f:
                data = f.read()
            replaced += 1
        new_info = zipfile.ZipInfo(filename=info.filename, date_time=info.date_time)
        new_info.compress_type = info.compress_type
        new_info.external_attr = info.external_attr
        new_info.create_system = info.create_system
        # Keep alignment-related extra for stored entries
        if info.compress_type == zipfile.ZIP_STORED:
            new_info.extra = info.extra
        zout.writestr(new_info, data)

    print(f"Replaced PPDs: {replaced}, stripped META-INF entries: {skipped_meta}")

print("Wrote", out, "size", os.path.getsize(out))
