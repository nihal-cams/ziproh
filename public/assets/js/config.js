/* ZIPROH – site configuration.
   Forms are static HTML. To receive submissions set `formEndpoint` to any service that accepts a
   multipart/form-data POST (Formspree, Getform, Basin, your own API …). Until it is set, forms validate
   fully and show a confirmation but nothing is transmitted. */
window.ZIPROH_CONFIG = {
  formEndpoint: "",                 // e.g. "https://formspree.io/f/xxxxxxx"
  adminEmail: "admin@ziproh.com",
  jobsEmail: "jobs@ziproh.com"
};
