# Trusted Treats

Website for Trusted Treats, an allergy-friendly cottage bakery.

## Deploy to Cloudflare Pages

1. Create a new GitHub repository and push this project.
2. In Cloudflare, choose **Workers & Pages → Create → Pages → Connect to Git** and select the repository.
3. Choose **None** as the framework preset. Set the build command to `exit 0` and the build output directory to `.` (the repository root).
4. Deploy. Cloudflare automatically uses `_redirects` for legacy PHP URLs and `_headers` for security and asset caching.

No server runtime, build step, database, or environment variables are required. The contact page uses email links, so it remains fully functional on static hosting.

## Local preview

Open `index.html` directly in a browser, or use any static-file server.
