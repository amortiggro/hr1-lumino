const express = require("express");
const bodyParser = require("body-parser");
const { GPT4All } = require("gpt4all");

const app = express();
app.use(bodyParser.json());

// Endpoint to handle scheduling requests
app.post("/schedule", async (req, res) => {
  const { prompt } = req.body;

  try {
    const gpt4all = new GPT4All("orca-mini"); // or "falcon"
    await gpt4all.init();
    await gpt4all.open();

    const output = await gpt4all.prompt(prompt);
    await gpt4all.close();

    res.json({ schedule: output });
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: "AI Scheduler failed" });
  }
});

app.listen(5000, () => {
  console.log("AI Scheduler running on http://localhost:5000");
});
