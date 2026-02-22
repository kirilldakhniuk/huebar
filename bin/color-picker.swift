import AppKit

let sampler = NSColorSampler()
sampler.show { color in
    guard let color = color?.usingColorSpace(.sRGB) else {
        exit(1)
    }

    let r = Int(round(color.redComponent * 255))
    let g = Int(round(color.greenComponent * 255))
    let b = Int(round(color.blueComponent * 255))

    print(String(format: "#%02x%02x%02x", r, g, b))
    exit(0)
}

RunLoop.main.run()
