<?php

// config/pdf-to-text.php

return [
    /*
     * المسار لبرنامج pdftotext
     * إحنا كده بنقول لارافيل "روح للمكان ده بالظبط"
     * (ده المسار اللي إنت بعتهولي)
     */
    'pdf_to_text_path' => 'C:/poppler/poppler-25.07.0/Library/bin/pdftotext.exe',

    /*
     * الخيارات اللي هنبعتها للبرنامج
     */
    'options' => [],

    /*
     * أقصى وقت للانتظار بالثواني
     */
    'timeout' => 60,
];