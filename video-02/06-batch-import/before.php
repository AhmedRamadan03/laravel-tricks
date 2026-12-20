<?php

// قبل: 80 جوب اتطلقوا بـ foreach، ومفيش متابعة.
// مين فشل؟ وصلوا فين؟ والعميل يشوف إيه؟
// وأي واحد فيهم فشل، مفيش حد بيعرف غير من failed_jobs.

foreach ($rows->chunk(500) as $chunk) {
    ImportProductsChunk::dispatch($chunk);
}
