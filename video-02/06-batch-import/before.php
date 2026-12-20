<?php

// قبل: 80 جوب اتطلقوا بـ foreach، ومفيش متابعة:
// مين فشل؟ وصلوا فين؟ والعميل يشوف إيه؟

foreach ($rows->chunk(500) as $chunk) {
    ImportProductsChunk::dispatch($chunk);
}
