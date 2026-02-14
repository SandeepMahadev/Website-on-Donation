const express = require('express');
const bodyParser = require('body-parser');
const nodemailer = require('nodemailer');

const app = express();
const PORT = process.env.PORT || 5500;


app.use(bodyParser.urlencoded({ extended: true }));
app.use(bodyParser.json());


app.use(express.static('public'));


app.post('/send', (req, res) => {
    const { name, email, message } = req.body;

    
    let transporter = nodemailer.createTransport({
        service: 'gmail', 
        auth: {
            user: 'vvce22cseaiml0090@gmail.com', 
            pass: '@sanjana123' 
        }
    });

    
    let mailOptions = {
        from: email,
        to: 'vvce22cseaiml0090@gmail.com',
        subject: `New message from ${name}`,
        text: message
    };

    // Send email
    transporter.sendMail(mailOptions, (error, info) => {
        if (error) {
            return console.log(error);
        }
        console.log('Message sent: %s', info.messageId);
        res.json({ message: 'Email sent successfully!' });
    });
});

app.listen(PORT, () => {
    console.log(`Server is running on port ${PORT}`);
});
