<?php
echo "Admin@123 → " . password_hash("Admin@123", PASSWORD_BCRYPT) . "<br>";
echo "Manager@123 → " . password_hash("Manager@123", PASSWORD_BCRYPT) . "<br>";
echo "Teller@123 → " . password_hash("Teller@123", PASSWORD_BCRYPT);
