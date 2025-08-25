"use client"

import { useState, useEffect } from "react"
import Link from "next/link"
import Image from "next/image"
import { Menu, X, Calendar, Camera, ShoppingBag } from "lucide-react"

export default function Navbar() {
  const [isOpen, setIsOpen] = useState(false)
  const [scrolled, setScrolled] = useState(false)

  useEffect(() => {
    const handleScroll = () => {
      setScrolled(window.scrollY > 20)
    }
    window.addEventListener("scroll", handleScroll)
    return () => window.removeEventListener("scroll", handleScroll)
  }, [])

  return (
    <nav
      className={`fixed top-0 left-0 right-0 z-50 transition-all duration-300 ${
        scrolled ? "bg-black/80 backdrop-blur-xl border-b border-white/10" : "bg-transparent"
      }`}
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-16 lg:h-20">
          {/* Logo */}
          <Link href="/" className="flex items-center space-x-3 group">
            <div className="relative w-10 h-10 lg:w-12 lg:h-12 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center group-hover:bg-white/20 transition-all duration-300">
              <Image src="/logo.png" alt="OnlyCars" width={32} height={32} className="rounded-full" />
            </div>
            <span className="text-xl lg:text-2xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">
              OnlyCars
            </span>
          </Link>

          {/* Desktop Navigation */}
          <div className="hidden lg:flex items-center space-x-8">
            <NavLink href="/events" icon={Calendar} text="Events" />
            <NavLink href="/gallery" icon={Camera} text="Gallery" />
            <NavLink href="/merchandise" icon={ShoppingBag} text="Merchandise" />
          </div>

          {/* Mobile menu button */}
          <button
            onClick={() => setIsOpen(!isOpen)}
            className="lg:hidden p-2 rounded-lg bg-white/10 backdrop-blur-sm border border-white/20 hover:bg-white/20 transition-all duration-300"
          >
            {isOpen ? <X size={24} /> : <Menu size={24} />}
          </button>
        </div>

        {/* Mobile Navigation */}
        <div
          className={`lg:hidden transition-all duration-300 overflow-hidden ${
            isOpen ? "max-h-64 opacity-100" : "max-h-0 opacity-0"
          }`}
        >
          <div className="py-4 space-y-2 bg-black/50 backdrop-blur-xl rounded-2xl border border-white/10 mt-4">
            <MobileNavLink href="/events" icon={Calendar} text="Events" onClick={() => setIsOpen(false)} />
            <MobileNavLink href="/gallery" icon={Camera} text="Gallery" onClick={() => setIsOpen(false)} />
            <MobileNavLink href="/merchandise" icon={ShoppingBag} text="Merchandise" onClick={() => setIsOpen(false)} />
          </div>
        </div>
      </div>
    </nav>
  )
}

function NavLink({ href, icon: Icon, text }: { href: string; icon: any; text: string }) {
  return (
    <Link
      href={href}
      className="flex items-center space-x-2 px-4 py-2 rounded-full bg-white/5 backdrop-blur-sm border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all duration-300 group"
    >
      <Icon size={18} className="group-hover:scale-110 transition-transform duration-300" />
      <span className="font-medium">{text}</span>
    </Link>
  )
}

function MobileNavLink({
  href,
  icon: Icon,
  text,
  onClick,
}: { href: string; icon: any; text: string; onClick: () => void }) {
  return (
    <Link
      href={href}
      onClick={onClick}
      className="flex items-center space-x-3 px-6 py-3 hover:bg-white/10 transition-all duration-300 group"
    >
      <Icon size={20} className="group-hover:scale-110 transition-transform duration-300" />
      <span className="font-medium">{text}</span>
    </Link>
  )
}
