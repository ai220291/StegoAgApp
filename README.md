# StegoAgApp

**Web-Based Image Steganography using Randomized LSB (Blue Channel)**

---

## Overview

StegoAgApp is a web-based image steganography application developed as a Final Year Project.
The system allows users to securely hide and extract secret messages within images using a **key-based randomized Least Significant Bit (LSB)** technique.

Unlike traditional LSB methods, this system improves concealment by combining:

* **Randomized embedding positions (key-based)**
* **Single-channel embedding (blue channel only)**

---

## Features

* Hide secret messages inside PNG and BMP images
* Extract hidden messages using the correct key
* Key-based randomization for embedding positions
* Blue channel-only modification for improved imperceptibility
* User authentication (login & registration)
* Input validation to prevent excessive processing time
* User-friendly error and warning messages

---

## Steganography Approach

### 1. Randomized LSB Embedding

* Embedding positions are generated using a **pseudo-random number generator (PRNG)**
* The PRNG is seeded using a **user-provided secret key**
* Ensures consistent embedding & extraction while reducing predictable patterns

### 2. Blue Channel Embedding

* Data is embedded only in the **blue channel** of the image
* Minimizes visual distortion since human vision is less sensitive to blue variations
* Avoids multi-channel modification patterns commonly used in detection

---

## Performance Evaluation

The system was evaluated using standard image quality metrics:

* **PSNR:** > 58 dB (excellent image quality)
* **MSE:** Very low distortion (close to 0)
* **SSIM:** > 0.998 (almost identical to original image)

These results indicate that the embedded images maintain **high visual fidelity and imperceptibility**, even with larger payload sizes.

---

## Security Evaluation

The system was tested using steganalysis tools such as **zsteg (Kali Linux)**.

* Traditional LSB methods → detectable and extractable
* StegoAgApp → no meaningful or readable output detected

This suggests that the combination of **randomized embedding and blue channel selection** improves resistance against common LSB-based steganalysis techniques.

⚠️ **Note:**
This system is not designed to guarantee complete undetectability.
It may still be vulnerable to advanced statistical or machine learning-based steganalysis.

---

## Comparison with Traditional LSB

| Feature               | Traditional LSB | StegoAgApp             |
| --------------------- | --------------- | ---------------------- |
| Embedding Pattern     | Sequential      | Randomized (key-based) |
| Channel Usage         | All channels    | Blue channel only      |
| Detectability (zsteg) | Detectable      | No meaningful output   |
| Image Quality         | Moderate        | High                   |

---
## Steganalysis Result (zsteg)

### Traditional LSB
![zsteg-traditional](screenshots/zsteg-traditional.png)

### StegoAgApp (Randomized LSB)
![zsteg-randomized](screenshots/zsteg-randomized.png)

## Technologies Used

* PHP (Object-Oriented Programming)
* HTML & CSS
* MySQL / MariaDB
* PHP GD Library
* PHPMailer (optional email feature)

---
## Repository Scope

This repository focuses on the **core steganography logic** of the system.

For simplicity and clarity, only the backend implementation of the randomized LSB algorithm is included, covering:

* Message embedding process
* Message extraction process
* Key-based randomization mechanism

The full web application (UI, authentication, and additional features) is not included in this repository.


## How to Run

This repository contains the **core backend logic** of the steganography system.

To test the implementation:

1. Clone this repository
2. Place it inside your web server directory (e.g., `htdocs`)
3. Start Apache using XAMPP or any local server
4. Use the provided sample images in the `sample-image-for-testing/` folder
5. Run the embedding or extraction scripts via browser or local server

> 💡 Tip:
> The sample images are recommended for initial testing to ensure compatibility and sufficient capacity.

> ⚠️ Note:
> This is not the full web application. UI, authentication, and additional features are not included in this repository.


## 📷 Screenshots

### 🔐 Login Page

![Login Page](screenshots/login-page.png)

### 📝 Hide Message Interface

Users can upload an image, enter a secret message, and provide a key for randomized embedding.
![Hide Message](screenshots/hide-message.png)

### 📤 Extract Message Interface

Users upload the stego image and input the correct key to retrieve the hidden message.
![Extract Message](screenshots/extract-message.png)


## ⚠️ Limitations

* No encryption is applied to the hidden message
* Security depends on key secrecy and randomness
* Limited to PNG and BMP formats
* Not resistant to advanced steganalysis techniques

---

## Future Improvements

* Add encryption for enhanced security
* Support more image formats (e.g., JPEG)
* Improve performance for large payloads
* Enhance user guidance and security explanations

---

## 👤 Author
Aghna Ilma Warahima  
Bachelor of Information Security  
Universiti Tun Hussein Onn Malaysia  

Developed as part of a Final Year Project (FYP)
---

## License

This project is licensed under the MIT License.
