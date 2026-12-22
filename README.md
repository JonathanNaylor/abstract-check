# Abstract Check

A small PHP library that flags common problems in a dissertation or thesis abstract: wrong length, future tense, citations, unexplained acronyms, lists and extra paragraphs. It has no runtime dependencies and never rewrites your text.

```sh
composer require jonathannaylor/abstract-check
```

```php
use JonathanNaylor\AbstractCheck\AbstractChecker;

$checker = new AbstractChecker(minWords: 200, maxWords: 300);

foreach ($checker->check($abstract) as $rule => $message) {
    echo "$rule: $message\n";
}
```

An empty array means nothing was flagged. The checks are simple patterns, so treat each result as a prompt to look again, not a verdict.

| Rule | Looks for |
| --- | --- |
| `too_short`, `too_long` | word count outside your limits (default 150 to 300) |
| `future_tense` | will, shall, going to |
| `citation` | (Smith, 2020) or [3] |
| `acronyms` | acronyms never spelled out with brackets |
| `list`, `paragraphs` | bullets, numbering or more than one paragraph |

Limits differ between universities, so set them from your own handbook.

Background reading: [how to write a dissertation abstract](https://www.theacademicpapers.co.uk/blog/how-to-write-dissertation-abstract/) by The Academic Papers UK.

MIT licence.
