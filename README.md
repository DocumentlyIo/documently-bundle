# Documently Symfony Bundle

## install

```
 {
  ...
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/documentlyio/documently-bundle.git"
    }
  ]
  ...
}
```

```
{
  ...
  "require": [
    "documently/documently-bundle": "0.*",
  ],
  ...
}
```


## Configuration

`config/packages/documently.yaml`:

```yaml
documently:
    mapping:
        App\Entity\Relation: uuid
```


