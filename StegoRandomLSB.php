<?php
class StegoRandomLSB {
    private $image;                // The image resource
    private $width;                // Width of the image
    private $height;               // Height of the image
    private $key;                  // Secret key for randomization
    private $usedCoordinates = []; // To store used pixel positions (x,y)

    // Constructor: Load the image and set up the seed for random number
    public function __construct($imagePath, $key) {
        $this->image = imagecreatefromstring(file_get_contents($imagePath)); // Load image from file
        if (!$this->image) {
            throw new Exception("Failed to load image.");
        }
        $this->width = imagesx($this->image);   // Get image width
        $this->height = imagesy($this->image);  // Get image height
        $this->key = $key;
        mt_srand($this->generateSeed($key));    // Set random seed using key
    }

    // Generate a seed based on the secret key using md5 hash
    private function generateSeed($key) {
        return hexdec(substr(md5($key), 0, 8)); // Use first 8 characters of md5 hash
    }

    // Get a random position in the image that has not been used yet
    private function getRandomPosition() {
        $maxAttempts = 5000;
        $attempts = 0;

        while ($attempts < $maxAttempts) {
            $x = mt_rand(0, $this->width - 1);  // set PRN from seed  x (berdiri, coloumn)
            $y = mt_rand(0, $this->height - 1); // Random y (tidur, row)
            $posKey = "$x,$y";                 // Create string key

            // If this position is not used, mark it and return
            if (!isset($this->usedCoordinates[$posKey])) {
                $this->usedCoordinates[$posKey] = true;
                return [$x, $y];
            }

            $attempts++;
        }

        // If all attempts fail.
        throw new Exception("All pixel positions have been used. Cannot hide or extract more data");
    }

    // Hide message inside the image using randomized LSB
    public function hideMessage($message) {
        $binary = '';
        $message .= "\0"; // Add null terminator to know where the message ends

        // Convert message to binary
        for ($i = 0; $i < strlen($message); $i++) {
            $binary .= sprintf('%08b', ord($message[$i])); // Each char to 8-bit binary
        }

        // Embed each bit into the least significant bit of random pixel blue value
        for ($i = 0; $i < strlen($binary); $i++) {
            [$x, $y] = $this->getRandomPosition();       // Get random pixel position
            $rgb = imagecolorat($this->image, $x, $y);   // Get pixel color
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;

            $b = ($b & 0xFE) | intval($binary[$i]);      // Replace LSB of blue with message bit
            $color = imagecolorallocate($this->image, $r, $g, $b); // Allocate new color
            imagesetpixel($this->image, $x, $y, $color);           // Set pixel
        }
    }

    // Extract the hidden message from the image
    public function extractMessage() {
        $binary = '';
        $extracted = '';
        $totalPixels = $this->width * $this->height;
        $maxBits = $totalPixels;         // Max bits to check
        $nullTerminatorFound = false;    // Flag to stop when message ends

        try {
            for ($i = 0; $i < $maxBits; $i++) {
                [$x, $y] = $this->getRandomPosition();   // Get random position using same key
                $rgb = imagecolorat($this->image, $x, $y);
                $b = $rgb & 0xFF;

                $binary .= ($b & 1);     // Get LSB of blue and add to binary string

                // Every 8 bits, convert to a character
                if (strlen($binary) % 8 === 0) {
                    $char = chr(bindec(substr($binary, -8))); // Convert binary decimal next to char
                    if ($char === "\0") {
                        $nullTerminatorFound = true; // Stop if end of message
                        break;
                    }
                    $extracted .= $char;
                }
            }

            if (!$nullTerminatorFound) {
                throw new Exception("No hidden message found in the image.");
            }

            return $extracted;
        } catch (Exception $e) {
            throw new Exception("Failed to extract message. " . $e->getMessage());
        }
    }

    // Get image dimensions
    public function getImageSize() {
        return [$this->width, $this->height];
    }

    // Save the image to file (default is PNG), or output directly if no path
    public function saveImage($outputPath = null, $type = 'png') {
        if ($type === 'png') {
            $outputPath ? imagepng($this->image, $outputPath) : imagepng($this->image);
        } else {
            $outputPath ? imagebmp($this->image, $outputPath) : imagebmp($this->image);
        }

        imagedestroy($this->image); // Free up memory
    }
}
