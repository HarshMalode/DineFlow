
import qrcode
import sys
import os

# Get URL and image path from PHP
url = sys.argv[1]
image_path = sys.argv[2]

# Create QR code
qr = qrcode.QRCode(
    version=1,
    box_size=10,
    border=4
)

# Add URL
qr.add_data(url)
qr.make(fit=True)

# Convert QR code into image
qr_image = qr.make_image(
    fill_color="black",
    back_color="white"
)

# Create output folder if it does not exist
os.makedirs(os.path.dirname(image_path), exist_ok=True)

# Save QR image
qr_image.save(image_path)

print("QR Code generated successfully!")
