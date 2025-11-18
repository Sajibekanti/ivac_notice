```markdown
 IVAC Notice Popup for WHMCS

A simple WHMCS hook that displays an English + Bangla popup when a customer adds products from specific product groups to the cart.  
This popup warns customers that they must add the **Indian Visa Website Whitelist** addon, otherwise the VPS will not work with the IVAC (Indian Visa) website.  
This helps prevent wrong orders and unnecessary support tickets.

---

 ✨ Features

- Automatic popup on the **cart page**
- Supports **multiple WHMCS product groups**
- English + Bangla warning message
- Simple one-file installation
- Fully compatible with WHMCS standard themes (Bootstrap)

---

 📦 Installation

 1. Create Hook File
Create a new file in your WHMCS installation:

```

/includes/hooks/ivac_notice.php

````

# 2. Paste the Hook Code
Copy the full code from this repository and paste it inside the file.

 3. Set Your Product Group IDs
Edit the following line inside the hook file:

```php
$targetGroupIds = [48];
````

To enable multiple groups:

```php
$targetGroupIds = [48, 52, 60];
```

 4. Save the File

No command or installation needed.
Hooks load automatically.

 5. Test It

1. Clear the cart
2. Add a product from one of the selected groups
3. Open the cart page:

```
/cart.php?a=view
```

You should now see the popup.

---

 🔎 Finding Your Product Group IDs

Go to:

```
WHMCS Admin → Setup → Products/Services → Products/Services
```

Click on a product group.
Check the URL:

```
action=editgroup&ids=48
```

Here **48** is your product group ID.

---

 🧩 Customization

 Change the popup text

Edit the text inside:

```html
<div class="modal-body"> ... </div>
```

 Change button text

Update:

```
I Understand / বুঝেছি
```

 Change design

You can customize Bootstrap HTML or add your own CSS.

---

 🆘 Need Help?

If you need:

* Different popups per group
* Blocking checkout unless the addon is added
* Auto-adding the required addon
* Styling to match your WHMCS template

Feel free to reach out — I can extend the hook for your specific needs.

---
