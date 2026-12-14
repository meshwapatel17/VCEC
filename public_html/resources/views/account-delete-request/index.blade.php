
<html>
   <head>
      <title>Account Deletion Request</title>
      <meta name="robots" content="noindex,nofollow">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
      <style>
         body{
         font-family:poppins;
         padding:2%;
         }h1{
         padding: 5rem;
         text-align: center;
         background: #9C27B0;
         color: #ffffff;
         margin-bottom: 2rem;
         }
      </style>
   </head>
<body>
  <div class="container mt-2">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm rounded-4">
          <div class="card-body p-4">
            <h1>Account Deletion Request</h1>
            <form action="https://formspree.io/f/xvgrayqk" method="POST">
              <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="_replyto" required>
              </div>
	      <div class="mb-3">
                <label for="email" class="form-label">Phone Number</label>
                <input type="email" class="form-control" id="phone" name="phone" required>
              </div>

	      <div class="mb-3">
                <label for="email" class="form-label">Subject</label>
                <input type="email" class="form-control" id="subject" name="subject" required>
              </div>

              <div class="mb-3">
                <label for="message" class="form-label">Your Message</label>
                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary w-100" style="background: #9C27B0;border-color: #9C27B0;border-radius: 2px;padding: 10px;">Send Message</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
