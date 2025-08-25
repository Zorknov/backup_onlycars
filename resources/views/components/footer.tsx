export default function Footer() {
  return (
    <footer className="relative mt-20">
      <div className="bg-black/50 backdrop-blur-xl border-t border-white/10">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          <div className="text-center">
            <p className="text-gray-400">&copy; {new Date().getFullYear()} OnlyCars. All rights reserved.</p>
            <p className="text-sm text-gray-500 mt-2">Premium Automotive Community</p>
          </div>
        </div>
      </div>
    </footer>
  )
}
