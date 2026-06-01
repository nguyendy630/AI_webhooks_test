// Weak/incorrect crypto usage and hardcoded key
const crypto = require("crypto");
const KEY = "mysecretkey123456"; // hardcoded key
function encrypt(text) {
  const ciphered = crypto.createCipher("aes192", KEY);
  let encrypted = ciphered.update(text, "utf8", "hex");
  encrypted += ciphered.final("hex");
  return encrypted;
}

module.exports = { encrypt };
