<?php

declare(strict_types=1);

namespace Ecommpay\Gate;

trait HasDotAccess
{
    abstract protected function getRawData(): array;

    /**
     * @return mixed|null
     */
    public function getValue(string $path)
    {
        $keys = explode('.', $path);
        $value = $this->getRawData();

        foreach ($keys as $key) {
            if (!is_array($value) || !array_key_exists($key, $value)) {
                return null;
            }
            $value = $value[$key];
        }

        return $value;
    }
}
