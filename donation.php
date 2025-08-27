<?php
$this->load->view('front/layout/header');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donate | AIIMS Nagpur</title>
</head>
<body style="margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; color: #333;">

  <!-- Button moved inside body but outside form, aligned right -->
  <div style="max-width: 960px; margin: 20px auto; text-align: right;">
    <a href="#" style="background-color: #0a66c2; color: white; padding: 10px 18px; border-radius: 4px; font-weight: 500; text-decoration: none; cursor: pointer;">
      Check Pending Transactions | Download Receipt
    </a>
  </div>

  <!-- Donation Form Container -->
  <div style="max-width: 960px; margin: 0 auto 20px auto; background: white; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.08); overflow: hidden;">

    <!-- Banner -->
    <div style="background-color: #1a1f5d; color: white; padding: 30px; text-align: center;">
      <h2 style="color:white; margin: 0; letter-spacing: 2px;">DONATE AND MAKE A DIFFERENCE!</h2>
      <p style="margin-top: 10px; font-size: 14px;">All donations will be awarded a donation receipt eligible for 80G exemption under Income TAX Act, 1961</p>
    </div>

    <!-- Form -->
    <form style="padding: 30px; display: flex; flex-direction: column; gap: 20px;">
      
      <!-- Name -->
      <div>
        <label style="font-weight: 500;">Name Of Donor</label><br>
        <input type="text" placeholder="Enter full name" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;">
      </div>

      <!-- City & Mobile Number -->
      <div style="display: flex; gap: 100px;">
        <div style="flex: 1;">
          <label style="font-weight: 500;">City</label><br>
          <input type="text" placeholder="City name" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;">
        </div>
        <div style="flex: 1;">
          <label style="font-weight: 500;">Mobile Number</label><br>
          <input type="text" placeholder="10-digit number" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;">
        </div>
      </div>

      <!-- Email & PAN -->
      <div style="display: flex; gap: 100px;">
        <div style="flex: 1;">
          <label style="font-weight: 500;">Email ID</label><br>
          <input type="email" placeholder="example@email.com" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;">
        </div>
        <div style="flex: 1;">
          <label style="font-weight: 500;">PAN Number <span style="color: red;">*</span></label><br>
          <input type="text" placeholder="ABCDE1234F" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;">
        </div>
      </div>

      <!-- Amount & Payment Method -->
      <div style="display: flex; gap: 100px;">
        <div style="flex: 1;">
          <label style="font-weight: 500;">Amount Of Donation <span style="color: red;">*</span></label><br>
          <input type="number" placeholder="Enter amount" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;">
        </div>
        <div style="flex: 1;">
          <label style="font-weight: 500;">Payment Method</label><br>
          <select style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;">
            <option>--- Select ---</option>
            <option>Internet Banking</option>
            <option>Credit Card</option>
            <option>Debit Card</option>
            <option>UPI</option>
            <option>Wallet</option>
          </select>
        </div>
      </div>

      <!-- Specific Cause -->
      <div>
        <label style="font-weight: 500;">Donation for specific cause</label><br>
        <input type="text" placeholder="E.g. Education, Healthcare" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;">
      </div>

      <!-- Address & Captcha -->
      <div style="display: flex; gap: 100px;">
        <div style="flex: 1;">
          <label style="font-weight: 500;">Address</label><br>
          <textarea placeholder="Full address" rows="4" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;"></textarea>
        </div>
        <div style="flex: 1;">
          <label style="font-weight: 500;">Captcha Code</label><br>
          <div style="display: flex; align-items: center; margin-top: 5px; gap: 10px;">
            <div id="captchaBox" style="background: #333; color: white; padding: 10px 20px; font-family: monospace; border-radius: 4px; letter-spacing: 2px;">v2LPZ</div>
            <input type="text" placeholder="Enter captcha" style="flex: 1; padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
            <button type="button" onclick="refreshCaptcha()" style="background: none; border: none; font-size: 18px; cursor: pointer;" title="Refresh Captcha">🔄</button>
          </div>
        </div>
      </div>

      <!-- Submit -->
      <div style="text-align: center; margin-top: 30px;">
        <button type="submit" style="background-color: #0a66c2; color: white; padding: 12px 30px; border: none; font-size: 16px; border-radius: 6px; font-weight: bold; cursor: pointer;">
          Make Payment
        </button>
      </div>
    </form>
  </div>

  <!-- Footer Note -->
  <p style="text-align: center; font-weight: 600; margin: 30px auto; max-width: 700px; font-size: 15px;">
    EXPERIENCE THE JOY OF GIVING WHILE <span style="color: #0a66c2;">AIIMS NAGPUR</span> ENSURES THAT THE DESERVING IS TOUCHED BY YOUR JOY!
  </p>

  <!-- JavaScript -->
  <script>
    function generateCaptcha(length = 5) {
      const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
      let captcha = '';
      for (let i = 0; i < length; i++) {
        captcha += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      return captcha;
    }

    function refreshCaptcha() {
      document.getElementById('captchaBox').innerText = generateCaptcha();
    }

    // Load initial captcha
    window.onload = refreshCaptcha;
  </script>

</body>
</html>

<?php
$this->load->view('front/layout/footer');
?>
