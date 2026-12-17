
const http = require("http");
const fs = require("fs");
const crypto = require("crypto");

const server = http.createServer((req, res) => {

    if (req.method === "GET" && req.url === "/") {
        res.writeHead(200, {"Content-Type": "text/html"});
        fs.createReadStream("index.html").pipe(res);
    }

    else if (req.method === "POST" && req.url === "/hash") {

        let body = "";

        req.on("data", chunk => body += chunk);

        req.on("end", () => {
            try {
                let data = JSON.parse(body);

                let hash = crypto.createHash("sha256")
                    .update(data.text)
                    .digest("hex");

                res.writeHead(200, {"Content-Type": "application/json"});
                res.end(JSON.stringify({hash: hash}));

            } catch {
                res.writeHead(400, {"Content-Type": "application/json"});
                res.end(JSON.stringify({error: "Invalid input"}));
            }
        });
    }

    else {
        res.writeHead(404);
        res.end("Not Found");
    }

});

server.listen(3000, () => {
    console.log("Server running at http://localhost:3000");
});
